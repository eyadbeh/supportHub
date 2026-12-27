import api from './axios';

export const ticketApi = {
  getPage: async (page = 1) => {
    const { data } = await api.get('/tickets', { params: { page } });
    return { tickets: data.data, meta: data.meta };
  },
  getOne: async (id) => {
    const response = await api.get(`/tickets/${id}`);
    return response.data.data || response.data;
  },
  create: async (data) => {
    const response = await api.post('/tickets', data);
    return response.data.data || response.data;
  },
  update: async (id, data) => {
    const response = await api.put(`/tickets/${id}`, data);
    return response.data.data || response.data;
  },
  getActivities: async (id) => {
    const response = await api.get(`/tickets/${id}/activities`);
    return response.data.data || response.data;
  }
};
