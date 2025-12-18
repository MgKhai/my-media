<template>
  <div class="container-fluid">
    <div class="row p-3">
      <div class="col-6 offset-3">
        <div class="card">
          <div class="card-body">
            Email:
            <input type="text" class="form-control" placeholder="Enter email..." v-model="userData.email">
            Password:
            <input type="password" class="form-control" placeholder="Enter password..." v-model="userData.password">
            <button class="btn mt-3" @click="loginProcess()">Login</button>
          </div>
        </div>
      </div>
    </div> 
  </div>
</template>

<script>
import axios from 'axios';

  export default {
    name: 'LoginView',
    data () {
      return {
        userData: {
          'email': '',
          'password': '' 
        },
      }
    },
    methods: {
      loginProcess () {
        axios.post('http://127.0.0.1:8000/api/user/login',this.userData).then((response)=>{
            if(response.data.token == null){
              console.log('no user');
            }else{
              this.$store.dispatch('setToken',response.data.token);
              this.$store.dispatch('setUserData',response.data.user);
              this.$router.push({
                name: 'home'
              });
            }
        })
      }
    }
  }
</script>


