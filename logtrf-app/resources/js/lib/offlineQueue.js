const STORAGE_KEY = 'logtrf_offline_attempts_v1';

export function generateAttemptUuid() {
    if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
        return crypto.randomUUID();
    }
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
        const r = (Math.random() * 16) | 0;
        const v = c === 'x' ? r : (r & 0x3) | 0x8;
        return v.toString(16);
    });
}

export function getOfflineQueue() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : [];
    } catch {
        return [];
    }
}

export function enqueueOfflineAttempt(item) {
    const queue = getOfflineQueue();
    queue.push({
        ...item,
        queued_at: new Date().toISOString(),
    });
    localStorage.setItem(STORAGE_KEY, JSON.stringify(queue));
    return queue.length;
}

export function clearOfflineQueue() {
    localStorage.removeItem(STORAGE_KEY);
}
