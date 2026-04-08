<template>
  <div>
    <h1>Subscribers & Subscriptions</h1>

    <!-- Filter by Subscriber -->
    <div class="filter-container">
      <label for="subscriber-select" class="filter-label">Filter by Subscriber:</label>
      <select
          id="subscriber-select"
          v-model="selectedSubscriberId"
          @change="filterSubscriptions"
          class="filter-select"
      >
        <option value="">All Subscribers</option>
        <option
            v-for="subscriber in subscribers"
            :key="subscriber.id"
            :value="subscriber.id"
        >
          {{ subscriber.name }} ({{ subscriber.email }})
        </option>
      </select>
    </div>

    <!-- Subscribers List -->
    <h2>Subscribers ({{ subscribers.length }})</h2>
    <div class="list-container">
      <div v-for="subscriber in subscribers" :key="subscriber.id" class="item-card">
        <strong>{{ subscriber.name }}</strong> — {{ subscriber.email }}
      </div>
    </div>

    <!-- Subscriptions List -->
    <h2>Subscriptions</h2>
    <div class="list-container">
      <div
          v-for="subscription in filteredSubscriptions"
          :key="subscription.id"
          class="item-card"
      >
        <strong>Service:</strong> {{ subscription.service }} |
        <strong>Topic:</strong> {{ subscription.topic }}
        <br>
        <small>Expires: {{ subscription.expired_at ? new Date(subscription.expired_at).toLocaleDateString() : 'Never' }}</small>
      </div>
    </div>

    <div v-if="filteredSubscriptions.length === 0" class="loading">
      No subscriptions found
    </div>
  </div>
</template>

<script>
import { fetchSubscribers } from '@/services/products.service.js';
import { fetchSubscriptions } from '@/services/categories.service.js';

export default {
  data() {
    return {
      subscribers: [],
      subscriptions: [],
      filteredSubscriptions: [],
      selectedSubscriberId: ''
    };
  },

  async created() {
    await this.loadData();
  },

  methods: {
    async loadData() {
      this.subscribers = await fetchSubscribers();
      this.subscriptions = await fetchSubscriptions();
      this.filteredSubscriptions = this.subscriptions;
    },

    async filterSubscriptions() {
      if (this.selectedSubscriberId) {
        this.filteredSubscriptions = await fetchSubscriptions(this.selectedSubscriberId);
      } else {
        this.filteredSubscriptions = this.subscriptions;
      }
    }
  }
};
</script>

<style scoped>
.product-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}

.product-card {
  background-color: white;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  border-radius: 8px;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.product-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
}

.product-image {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.product-info {
  padding: 15px;
}

.product-title {
  font-size: 1.2em;
  font-weight: bold;
}

.product-description {
  font-size: 1em;
  color: #666;
}

.product-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 15px;
}

.product-price {
  font-size: 1.1em;
  font-weight: bold;
}

.add-to-cart-btn {
  padding: 8px 16px;
  background-color: #007bff;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.add-to-cart-btn:hover {
  background-color: #0056b3;
}

.loading {
  font-size: 1.5em;
  color: #007bff;
  text-align: center;
  margin-top: 20px;
}

.filter-container {
  margin-bottom: 20px;
  display: flex;
  align-items: center;
}

.filter-label {
  font-size: 1.1em;
  margin-right: 10px;
}

.filter-select {
  padding: 8px;
  font-size: 1em;
  border-radius: 4px;
  border: 1px solid #ddd;
}
</style>