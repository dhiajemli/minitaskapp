<script setup>
import { ref, computed, onMounted } from 'vue'
import tacheService from './services/tacheService'

const taches = ref([])
const nouveauLibelle = ref('')
const recherche = ref('')        // 🆕 texte tapé dans la barre de recherche
const message = ref(null)        // 🆕 { type: 'succes' | 'erreur', texte: '...' } ou null
let minuteur = null              // 🆕 pour faire disparaître le message après 3 s

// ── STATISTIQUES (sur TOUTES les tâches) ────────────────
const total     = computed(() => taches.value.length)
const terminees = computed(() => taches.value.filter(t => t.terminee).length)
const enCours   = computed(() => total.value - terminees.value)

// 🆕 ── RECHERCHE ────────────────────────────────────────
const tachesFiltrees = computed(() => {
  const terme = recherche.value.trim().toLowerCase()
  if (terme === '') return taches.value
  return taches.value.filter(t => t.libelle.toLowerCase().includes(terme))
})

// 🆕 ── MESSAGES ─────────────────────────────────────────
function afficherMessage(type, texte) {
  message.value = { type, texte }
  clearTimeout(minuteur)                                  // annule le minuteur précédent
  minuteur = setTimeout(() => (message.value = null), 3000)
}

// Transforme une erreur Axios en phrase compréhensible
function texteErreur(error) {
  if (!error.response) {
    return 'Impossible de contacter le serveur. Laravel est-il démarré ?'
  }
  switch (error.response.status) {
    case 422: return error.response.data.message          // message de validation de Laravel
    case 404: return "Cette tâche n'existe plus."
    default:  return `Erreur serveur (code ${error.response.status}).`
  }
}

// ── AFFICHER ────────────────────────────────────────────
async function chargerTaches() {
  try {
    const response = await tacheService.getAll()
    taches.value = response.data
  } catch (error) {
    afficherMessage('erreur', texteErreur(error))
  }
}

onMounted(chargerTaches)

// ── AJOUTER ─────────────────────────────────────────────
async function ajouterTache() {
  const libelle = nouveauLibelle.value.trim()
  if (libelle === '') {
    afficherMessage('erreur', 'Veuillez saisir un libellé.')
    return
  }

  try {
    const response = await tacheService.create(libelle)
    taches.value.unshift(response.data)
    nouveauLibelle.value = ''
    afficherMessage('succes', `Tâche « ${libelle} » ajoutée.`)
  } catch (error) {
    afficherMessage('erreur', texteErreur(error))
  }
}

// ── MODIFIER (checkbox) ─────────────────────────────────
async function basculerTache(tache, event) {
  try {
    const response = await tacheService.update(tache.id, { terminee: !tache.terminee })
    tache.terminee = response.data.terminee
    afficherMessage('succes', tache.terminee ? 'Tâche terminée 🎉' : 'Tâche remise en cours.')
  } catch (error) {
    event.target.checked = tache.terminee   // 🆕 remet la case dans son état réel
    afficherMessage('erreur', texteErreur(error))
  }
}

// ── SUPPRIMER ───────────────────────────────────────────
async function supprimerTache(tache) {
  if (!confirm(`Supprimer la tâche « ${tache.libelle} » ?`)) return

  try {
    await tacheService.remove(tache.id)
    taches.value = taches.value.filter(t => t.id !== tache.id)
    afficherMessage('succes', 'Tâche supprimée.')
  } catch (error) {
    afficherMessage('erreur', texteErreur(error))
  }
}
</script>

<template>
  <main class="app">
    <h1>📝 Mini-Task</h1>

    <!-- Statistiques -->
    <div class="stats">
      <div class="stat">
        <strong>{{ total }}</strong>
        <span>Total</span>
      </div>
      <div class="stat stat-encours">
        <strong>{{ enCours }}</strong>
        <span>En cours</span>
      </div>
      <div class="stat stat-terminees">
        <strong>{{ terminees }}</strong>
        <span>Terminées</span>
      </div>
    </div>

    <!-- 🆕 Message de succès / d'erreur -->
    <Transition name="fondu">
      <p v-if="message" class="message" :class="message.type">
        {{ message.texte }}
      </p>
    </Transition>

    <!-- Formulaire d'ajout -->
    <form class="ajout" @submit.prevent="ajouterTache">
      <input v-model="nouveauLibelle" placeholder="Nouvelle tâche…" />
      <button type="submit">Ajouter</button>
    </form>

    <!-- 🆕 Recherche -->
    <input
      v-model="recherche"
      class="recherche"
      type="search"
      placeholder="🔍 Rechercher une tâche…"
    />

    <!-- Liste (🆕 on boucle sur tachesFiltrees) -->
    <ul class="liste">
      <li v-for="tache in tachesFiltrees" :key="tache.id" :class="{ fait: tache.terminee }">
        <label>
          <input
            type="checkbox"
            :checked="tache.terminee"
            @change="basculerTache(tache, $event)"
          />
          <span class="libelle">{{ tache.libelle }}</span>
        </label>
        <button class="supprimer" title="Supprimer" @click="supprimerTache(tache)">🗑️</button>
      </li>
    </ul>

    <!-- 🆕 Deux messages "vide" différents -->
    <p v-if="taches.length === 0" class="vide">Aucune tâche pour le moment.</p>
    <p v-else-if="tachesFiltrees.length === 0" class="vide">
      Aucune tâche ne correspond à « {{ recherche }} ».
    </p>
  </main>
</template>

<!-- Style global (non scoped) : s'applique à toute la page -->
<style>
body {
  margin: 0;
  background: #f1f5f9;
  font-family: system-ui, -apple-system, sans-serif;
  color: #1e293b;
}
</style>

<!-- Styles du composant (scoped) : s'appliquent seulement à App.vue -->
<style scoped>
.app {
  max-width: 560px;
  margin: 3rem auto;
  padding: 2rem;
  background: white;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
}

h1 {
  margin: 0 0 1.5rem;
  text-align: center;
}

/* ── Statistiques ── */
.stats {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 0.75rem;
  margin-bottom: 1.5rem;
}
.stat {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 0.75rem;
  border-radius: 12px;
  background: #e0e7ff;
  color: #3730a3;
}
.stat strong { font-size: 1.75rem; }
.stat span   { font-size: 0.85rem; }
.stat-encours   { background: #fef3c7; color: #92400e; }
.stat-terminees { background: #dcfce7; color: #166534; }

/* ── Messages ── */
.message {
  padding: 0.75rem 1rem;
  border-radius: 8px;
  margin: 0 0 1rem;
}
.message.succes { background: #dcfce7; color: #166534; }
.message.erreur { background: #fee2e2; color: #991b1b; }

.fondu-enter-active,
.fondu-leave-active { transition: opacity 0.3s; }
.fondu-enter-from,
.fondu-leave-to     { opacity: 0; }

/* ── Champs ── */
input:not([type='checkbox']) {
  flex: 1;
  padding: 0.65rem 0.9rem;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 1rem;
}
input:focus {
  outline: 2px solid #6366f1;
  border-color: transparent;
}
.ajout {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 0.75rem;
}
.ajout button {
  padding: 0 1.25rem;
  border: none;
  border-radius: 8px;
  background: #6366f1;
  color: white;
  font-size: 1rem;
  cursor: pointer;
}
.ajout button:hover { background: #4f46e5; }
.recherche {
  width: 100%;
  box-sizing: border-box;
  margin-bottom: 1rem;
}

/* ── Liste ── */
.liste {
  list-style: none;
  padding: 0;
  margin: 0;
}
.liste li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.75rem 0.5rem;
  border-bottom: 1px solid #e2e8f0;
}
.liste li:last-child { border-bottom: none; }
.liste label {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  cursor: pointer;
}
.liste input[type='checkbox'] {
  width: 1.15rem;
  height: 1.15rem;
  accent-color: #6366f1;
}
.fait .libelle {
  text-decoration: line-through;
  color: #94a3b8;
}
.supprimer {
  border: none;
  background: none;
  font-size: 1.1rem;
  cursor: pointer;
  opacity: 0.4;
}
.supprimer:hover { opacity: 1; }

.vide {
  text-align: center;
  color: #94a3b8;
  margin: 1.5rem 0 0;
}
</style>