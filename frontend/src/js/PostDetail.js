import axios from "axios";
import { mapGetters } from "vuex";
export default {
    name: 'PostDetail',
    data() {
        return {
            post: '',
            viewCount: ''
        }
    },
    methods: {
        backHomePage() {
            history.back();
        },
        postDetail() {
            let postDetail = {
                post_id: this.$route.params.post_id
            };

            axios.post('http://127.0.0.1:8000/api/post/detail', postDetail).then((response) => {
                this.post = response.data.post;
                this.post['image'] = 'http://127.0.0.1:8000/postImages/' + this.post['image'];
            })
        },
        getViewCount() {
            let actionLogData = {
                'user_id': this.getUserData.id,
                'post_id': this.$route.params.post_id
            };

            axios.post('http://127.0.0.1:8000/api/post/view/count', actionLogData).then((response) => {
                this.viewCount = response.data.viewCount;
            });
        },
        checkToken() {
            if (this.getToken != null && this.getToken != undefined && this.getToken != '') {
                this.postDetail();
                this.getViewCount();
            } else {
                this.$router.push({
                    name: 'loginpage'
                })
            }
        }
    },
    computed: {
        ...mapGetters(['getToken', 'getUserData'])
    },
    mounted() {
        this.checkToken();

    }
}