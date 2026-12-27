import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const view = readFileSync(new URL('../resources/views/notes/show.blade.php', import.meta.url), 'utf8');
const polling = view.slice(view.indexOf('function buildMessagesSnapshot('), view.indexOf('@if($hasTimeExpiry)', view.indexOf('async function pollMessages(')));

test('each participant hears only new incoming batches, even after repeated polls', async () => {
    const participants = ['alice', 'bob', 'carol'];
    const messages = [{ id: 'msg_init_1', is_initial: true, sender_id: 'alice' }];
    const clients = participants.map(myClientId => {
        const client = {
            myClientId, serverToken: 'example', noteId: 1, myChatName: '', initialContent: '',
            initialFile: null, initialFiles: [], isServerDestroyed: false, isUserScrolledUp: false,
            isPollingInFlight: false, hasCompletedInitialPoll: false, knownIncomingMessageIds: new Set(),
            messagesStore: [], lastMessagesSnapshot: '', pollAbortController: null,
            AbortController, setTimeout, clearTimeout, console: { error: assert.fail },
            document: { hidden: false, getElementById: () => null },
            fetch: async () => ({ ok: true, json: async () => ({ messages: structuredClone(messages) }) }),
            renderAllMessages() {}, sounds: [],
            playSound: type => client.sounds.push(type),
        };
        vm.runInNewContext(polling, client);
        return client;
    });
    const poll = () => Promise.all(clients.map(client => client.pollMessages()));
    const counts = () => clients.map(client => client.sounds.length);
    await poll();
    assert.deepEqual(counts(), [0, 0, 0]);
    for (const id of ['1', '2', '3']) messages.push({ id, sender_id: 'bob', file: { name: id + '.jpg' } });
    await poll();
    assert.deepEqual(counts(), [1, 0, 1]);
    messages[1].is_read = true;
    messages[2].reaction = '👍';
    messages[3].is_deleted = true;
    for (let i = 0; i < 48; i++) await poll();
    assert.deepEqual(counts(), [1, 0, 1]);
    messages.push({ id: '4', sender_id: 'carol', content: 'Hello' });
    await poll();
    await poll();
    assert.deepEqual(counts(), [2, 1, 1]);
});
