<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import Header from '../components/AppHeader.vue';


const page = usePage();
</script>

<template>
    <Header />
    <div class="flex justify-center mt-10">
        <div class="card">
            <div class="width-800px">
                <h2 class="px-2 mt-4 text-2xl font-bold text-center">Welcome to BSU Portal</h2><br>
            </div><hr><br>
            <div class="container items-center text-center">
                <button class="lpbutton mb-3 text-lg text-white hover:bg-[#0B8505] bg-[#096B04] hover:bg-green-500 font-bold py-1 px-2 rounded">
                    Administrator
                </button><br>
                <button class="lpbutton mb-3 text-lg text-white hover:bg-[#0B8505] bg-[#096B04] hover:bg-green-500 font-bold py-1 px-2 rounded ">
                    Instructor
                </button><br>
                <button class="lpbutton mb-6 text-lg text-white hover:bg-[#0B8505] bg-[#096B04] hover:bg-green-500 font-bold py-1 px-2 rounded ">
                    Student
                </button>
            </div>
        </div>
    </div>
</template>
<style lang="css" scoped>
.card {
  box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
  transition: 0.3s;
  width: 40%;
  border-radius: 5px;
  background-color: #F7F7E6;
}

.card:hover {
  box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);
}

img {
  border-radius: 5px 5px 0 0;
}

.container {
  padding: 2px 16px;
}

.lpbutton {
  width: 100%;
  max-width: 350px;
  border: 2px solid #fff709;
}
</style>
