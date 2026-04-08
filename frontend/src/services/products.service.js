const API_BASE = '/php/api';

export async function fetchSubscribers() {
    try {
        const response = await fetch(`${API_BASE}/subscribers`);
        if (!response.ok) throw new Error('Network response was not ok');

        const data = await response.json();
        return data.data || [];
    } catch (error) {
        console.error('Error fetching subscribers:', error);
        return [];
    }
}
