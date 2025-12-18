import { createStore } from 'vuex'

export default createStore({
  state: {
    userData: {},
    token: '',
    tokenStatus: false
  },
  getters: {
    getUserData: state => state.userData,
    getToken: state => state.token,
    getTokenStatus: state => state.tokenStatus
  },
  mutations: {
  },
  actions: {
    setToken: ({state},value) => state.token = value,
    setUserData: ({state},value) => state.userData = value,
    setTokenStatus: ({state}, value) => state.tokenStatus = value
  },
  modules: {
  }
})
