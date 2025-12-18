import axios from 'axios';
import { mapGetters } from 'vuex';
export default {
    name: 'HomeView',
    data() {
        return {
            postLists: [],
            categoryLists: [],
            searchKey: '',
        }
    },
    methods: {
        getAllPost() {
            axios.get('http://127.0.0.1:8000/api/all/post').then((response) => {
                // handle success
                this.postLists = response.data.posts;
                for (let i = 0; i < this.postLists.length; i++) {
                    this.postLists[i].image = 'http://127.0.0.1:8000/postImages/' + this.postLists[i].image;
                }
            })
        },
        getAllCategory() {
            axios.get('http://127.0.0.1:8000/api/all/category').then((response) => {
                // handle success
                this.categoryLists = response.data.categories;
            })
        },
        search() {
            let searchInput = {
                'key': this.searchKey
            };

            axios.post('http://127.0.0.1:8000/api/post/search', searchInput).then((response) => {
                this.postLists = response.data.searchData;
                this.searchKey = '';
                for (let i = 0; i < this.postLists.length; i++) {
                    this.postLists[i].image = 'http://127.0.0.1:8000/postImages/' + this.postLists[i].image;
                }
            })
        },
        searchCategory(id) {
            if (id == '') {
                this.getAllPost();
            } else {
                let searchInput = {
                    'key': id
                };

                axios.post('http://127.0.0.1:8000/api/category/search', searchInput).then((response) => {
                    this.postLists = response.data.searchData;
                    for (let i = 0; i < this.postLists.length; i++) {
                        this.postLists[i].image = 'http://127.0.0.1:8000/postImages/' + this.postLists[i].image;
                    }
                })
            }
        },
        postDetailPage(post_id) {
            this.$router.push({
                name: 'postdetail',
                params: {
                    post_id: post_id
                }
            });
        },
        loginPage() {
            this.$router.push({
                name: 'loginpage',
            });
        },
        logout() {
            this.$store.dispatch('setToken', null);
            this.$store.dispatch('setUserData', null);
            this.$store.dispatch('setTokenStatus', false);
            this.$router.push({
                name: 'home'
            });
        },
        checkTokenStatus() {
            if (this.getToken != null && this.getToken != undefined && this.getToken != "") {
                this.$store.dispatch('setTokenStatus', true);
            } else {
                this.$store.dispatch('setTokenStatus', false);
            }
        }
    },
    computed: {
        ...mapGetters(['getUserData', 'getToken', 'getTokenStatus'])
    },
    mounted() {
        this.checkTokenStatus();
        this.getAllPost();
        this.getAllCategory();
    }
}