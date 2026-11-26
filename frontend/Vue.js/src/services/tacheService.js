import axios from 'axios'

// Une instance Axios préconfigurée : on n'écrit l'adresse de l'API qu'une seule fois
const api = axios.create({
  baseURL: 'http://127.0.0.1:8000/api',
  headers: { Accept: 'application/json' },
})

export default {
  // GET /api/taches
  getAll() {
    return api.get('/taches')
  },

  // POST /api/taches
  create(libelle) {
    return api.post('/taches', { libelle })
  },

  // PUT /api/taches/{id}
  update(id, data) {
    return api.put(`/taches/${id}`, data)
  },

  // DELETE /api/taches/{id}
  remove(id) {
    return api.delete(`/taches/${id}`)
  },
}