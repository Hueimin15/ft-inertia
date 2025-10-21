<template>
  <div class="login-page">
    <div class="overlay">
      <img src="@/assets/logo1.png" alt="Logo" class="logo" />
      <div class="login-card">
        <h2>Login</h2>
        <input type="text" placeholder="USERNAME" v-model="username" />
        <input type="password" placeholder="PASSWORD" v-model="password" />
        <button @click="handleLogin">Next</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'  

const username = ref('')
const password = ref('')
// 預設權限帳號
const accounts = [
  { username: 'staff', password: '123456', role: 'staff', path: '/home' },
  { username: 'review', password: '123456', role: 'reviewer', path: '/home/reviewer' },
  { username: 'deliver', password: '123456', role: 'deliver', path: '/home/deliver' },
]

function handleLogin() {
  const inputUser = username.value.trim()
  const inputPass = password.value
  const user = accounts.find(
    (a) => a.username === inputUser && a.password === inputPass
  )

  if (!user) {
    alert('帳號或密碼錯誤')
    return
  }
  localStorage.setItem('currentUser', JSON.stringify(user))
  router.visit(user.path)
}
</script>

<style scoped>
.login-page {
  width: 100%;
  height: 100vh;
  background: url("@/assets/bg1.png") no-repeat center center / cover;
  display: flex;
  justify-content: center;
  align-items: center;
}

.overlay {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 20px;
  transform: translateY(-3vh);
}

.logo {
  width: clamp(80px, 9vw, 120px);
  height: auto;
  user-select: none;
  pointer-events: none;
}

.login-card {
  width: min(95vw, 640px);
  padding: clamp(28px, 4vw, 60px);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.45);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  box-shadow: 0 8px 28px rgba(0, 0, 0, 0.2);
  text-align: center;
}

.login-card h2 {
  margin: 0 0 clamp(18px, 2.4vw, 30px);
  font-weight: 800;
  font-size: clamp(26px, 3vw, 36px);
  letter-spacing: 0.6px;
}

.login-card input {
  width: 100%;
  margin: clamp(10px, 1.6vw, 14px) 0;
  padding: clamp(14px, 2vw, 20px) clamp(18px, 2.4vw, 22px);
  font-size: clamp(16px, 1.8vw, 20px);
  border: none;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.95);
  outline: 2px solid transparent;
  transition: outline-color .2s ease, box-shadow .2s ease;
}

.login-card input:focus {
  outline-color: rgba(45, 134, 89, 0.45);
  box-shadow: 0 0 0 5px rgba(45, 134, 89, 0.15);
}

.login-card button {
  width: 100%;
  margin-top: clamp(14px, 2vw, 20px);
  padding: clamp(14px, 2.2vw, 20px);
  font-size: clamp(17px, 1.8vw, 22px);
  font-weight: 700;
  border: none;
  border-radius: 999px;
  background: #2d8659;
  color: #fff;
  cursor: pointer;
  transition: transform .03s ease, background .2s ease, box-shadow .2s ease;
}

.login-card button:hover { background: #256d47; }
.login-card button:active { transform: translateY(1px); }

@media (min-width: 768px) and (max-width: 1199px) {
  .login-card { width: min(90vw, 640px); }
}
@media (min-width: 1200px) {
  .login-card { width: 640px; }
}
@media (max-width: 360px) {
  .login-card { padding: 20px; }
}
</style>
