const API_BASE = '/php/api';
export async function fetchSubscriptions(subscriberId = null) {
    try {
        let url = `${API_BASE}/subscriptions`;

        if (subscriberId) {
            url += `?subscriber_id=${subscriberId}`;
        }

        const response = await fetch(url);
        if (!response.ok) throw new Error('Network response was not ok');

        const data = await response.json();
        return data.data || [];
    } catch (error) {
        console.error('Error fetching subscriptions:', error);
        return [];
    }
}