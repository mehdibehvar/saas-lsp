// stores/authStore.js
import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useAuthStore = defineStore('auth', () => {
    const uniqueKey = ref(null);
    const expireAt = ref(0);

    const setUniqueKey = (key) => {
        uniqueKey.value = key;
    };

    const setExpireAt = (expireTime) => {
        expireAt.value = expireTime;
    };

    return {
        uniqueKey,
        expireAt,
        setUniqueKey,
        setExpireAt,
    };
});
