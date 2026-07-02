document.addEventListener('alpine:init', () => {
  Alpine.store('cart', {
    items: [],
    count: 0,
    sumFormatted: '',
    open: false,
    loading: false,

    init() {
      this.refresh();
    },

    apply(data) {
      if (!data) return;
      this.items = data.items || [];
      this.count = data.count || 0;
      this.sumFormatted = data.sumFormatted || '';
    },

    async request(url, params) {
      const options = { headers: { 'Accept': 'application/json' } };
      if (params) {
        options.method = 'POST';
        options.headers['Content-Type'] = 'application/x-www-form-urlencoded';
        options.body = new URLSearchParams(params).toString();
      }
      try {
        const res = await fetch(url, options);
        if (!res.ok) return null;
        return await res.json();
      } catch (e) {
        return null;
      }
    },

    async refresh() {
      this.apply(await this.request('/cart'));
    },

    async add(id, quantity = 1) {
      this.loading = true;
      const data = await this.request('/cart/add', { id, quantity });
      this.loading = false;
      if (data) {
        this.apply(data);
        this.open = true;
      }
    },

    async setQuantity(key, quantity) {
      this.apply(await this.request('/cart/update', { key, quantity }));
    },

    async remove(key) {
      this.apply(await this.request('/cart/remove', { key }));
    },
  });
});
