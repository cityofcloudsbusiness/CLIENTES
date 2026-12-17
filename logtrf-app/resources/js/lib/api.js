const CSRF_TOKEN = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

async function request(url, options = {}) {
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': CSRF_TOKEN(),
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        ...(options.headers || {}),
    };

    const response = await fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers,
    });

    const isJson = response.headers.get('content-type')?.includes('application/json');
    const data = isJson ? await response.json() : null;

    if (!response.ok) {
        const error = new Error(data?.message || 'Erro de comunicação com o servidor.');
        error.status = response.status;
        error.errors = data?.errors || null;
        throw error;
    }

    return data;
}

export const api = {
    getOnboardingMeta: () => request('/api/v1/meta/onboarding'),
    getMe: () => request('/api/v1/auth/me'),
    login: (payload) => request('/api/v1/auth/login', { method: 'POST', body: JSON.stringify(payload) }),
    register: (payload) => request('/api/v1/auth/register', { method: 'POST', body: JSON.stringify(payload) }),
    logout: () => request('/api/v1/auth/logout', { method: 'POST' }),
    completeTutorial: () => request('/api/v1/auth/tutorial/complete', { method: 'POST' }),

    getHome: (moduleId = null) =>
        request(`/api/v1/game/home${moduleId ? `?module_id=${encodeURIComponent(moduleId)}` : ''}`),
    getChallenges: (params = {}) => {
        const qs = new URLSearchParams(params).toString();
        return request(`/api/v1/game/challenges${qs ? `?${qs}` : ''}`);
    },
    submitAttempt: (challengeId, payload) =>
        request(`/api/v1/game/challenges/${challengeId}/attempt`, {
            method: 'POST',
            body: JSON.stringify(payload),
        }),
    completeStage: (stageNumber, payload) =>
        request(`/api/v1/game/stages/${stageNumber}/complete`, {
            method: 'POST',
            body: JSON.stringify(payload),
        }),
    syncOfflineBatch: (items) =>
        request('/api/v1/game/sync-offline', {
            method: 'POST',
            body: JSON.stringify({ items }),
        }),
    getMemoryQueue: () => request('/api/v1/game/memory-queue'),
    getMissionsRanking: (scope = 'unit') => request(`/api/v1/game/missions-ranking?scope=${encodeURIComponent(scope)}`),

    getLeadershipDashboard: (params = {}) => {
        const cleaned = Object.fromEntries(
            Object.entries(params).filter(([, v]) => v !== '' && v !== null && v !== undefined)
        );
        const qs = new URLSearchParams(cleaned).toString();
        return request(`/api/v1/leadership/dashboard${qs ? `?${qs}` : ''}`);
    },
    acknowledgeDdsAlert: (alertId) =>
        request(`/api/v1/leadership/dds-alerts/${alertId}/acknowledge`, { method: 'POST' }),
    getCollaboratorHistory: (userId) =>
        request(`/api/v1/leadership/collaborators/${userId}/history`),

    getCmsData: () => request('/api/v1/cms/challenges'),
    createCmsModule: (payload) =>
        request('/api/v1/cms/modules', { method: 'POST', body: JSON.stringify(payload) }),
    createCmsChallenge: (payload) =>
        request('/api/v1/cms/challenges', { method: 'POST', body: JSON.stringify(payload) }),
    updateCmsChallenge: (challengeId, payload) =>
        request(`/api/v1/cms/challenges/${challengeId}`, { method: 'PUT', body: JSON.stringify(payload) }),
    featureCmsChallenge: (challengeId) =>
        request(`/api/v1/cms/challenges/${challengeId}/feature`, { method: 'POST' }),
    createCmsCampaign: (payload) =>
        request('/api/v1/cms/campaigns', { method: 'POST', body: JSON.stringify(payload) }),

    getSupremeCtrs: (search = '') =>
        request(`/api/v1/supreme/ctrs${search ? `?search=${encodeURIComponent(search)}` : ''}`),
    updateSupremeCtrRole: (userId, accessRole) =>
        request(`/api/v1/supreme/ctrs/${userId}/role`, {
            method: 'POST',
            body: JSON.stringify({ access_role: accessRole }),
        }),
};
