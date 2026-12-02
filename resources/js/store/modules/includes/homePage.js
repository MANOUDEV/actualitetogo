import axios from "axios";
 
const state = {
    togoPolitique: [],
    economie: [],
    aNePasManquer: [],
    international: [],
    afrique: [],
    important: [],
    societe: [],
    sport: [],
    culture: [],
    necrologie: [],
    opinion: [],
    faitsDivers: [],
    education: [],
    chronique: [],
    conseilDesMinistres: [],
    media: [],
    loading: {},
    error: {},
};

const mutations = {
    SET_HOME_PUBLICATIONS(state, { key, publications }) {
        state[key] = publications;
    },

    SET_HOME_LOADING(state, { key, status }) {
        state.loading = {
            ...state.loading,
            [key]: status,
        };
    },

    SET_HOME_ERROR(state, { key, error }) {
        state.error = {
            ...state.error,
            [key]: error,
        };
    },
};

const createFetchAction = (key, endpoint) => {
    return async ({ commit }) => {
        commit("SET_HOME_LOADING", {
            key,
            status: true,
        });

        commit("SET_HOME_ERROR", {
            key,
            error: null,
        });

        try {
            const response = await axios.get(endpoint);
            const publications = response.data.data || [];

            commit("SET_HOME_PUBLICATIONS", {
                key,
                publications,
            });

            return publications;
        } catch (error) {
            const message =
                error.response?.data?.message ||
                error.message ||
                "Erreur lors du chargement des publications.";

            commit("SET_HOME_ERROR", {
                key,
                error: message,
            });

            throw error;
        } finally {
            commit("SET_HOME_LOADING", {
                key,
                status: false,
            });
        }
    };
};

const actions = {
    fetchTogoPolitique: createFetchAction(
        "togoPolitique",
        "/api/home/togo-politique",
    ),

    fetchEconomie: createFetchAction("economie", "/api/home/economie"),

    fetchANePasManquer: createFetchAction(
        "aNePasManquer",
        "/api/home/a-ne-pas-manquer",
    ),

    fetchInternational: createFetchAction(
        "international",
        "/api/home/international",
    ),

    fetchAfrique: createFetchAction("afrique", "/api/home/afrique"),

    fetchImportant: createFetchAction("important", "/api/home/important"),

    fetchSociete: createFetchAction("societe", "/api/home/societe"),

    fetchSport: createFetchAction("sport", "/api/home/sport"),

    fetchCulture: createFetchAction("culture", "/api/home/culture"),

    fetchNecrologie: createFetchAction("necrologie", "/api/home/necrologie"),

    fetchOpinion: createFetchAction("opinion", "/api/home/opinion"),

    fetchFaitsDivers: createFetchAction("faitsDivers", "/api/home/faits-divers"),

    fetchEducation: createFetchAction("education", "/api/home/education"),

    fetchChronique: createFetchAction("chronique", "/api/home/chronique"),

    fetchConseilDesMinistres: createFetchAction(
        "conseilDesMinistres",
        "/api/home/conseil-des-ministres",
    ),

    fetchMedia: createFetchAction("media", "/api/home/media"),
};

const getters = {
    getHomePublications: (state) => state,
    isHomeLoading: (state) => (key) => state.loading[key] || false,
    getHomeError: (state) => (key) => state.error[key] || null,
};

export default {
    namespaced: true,
    state,
    mutations,
    actions,
    getters,
};
