<template>


    <div>
        <ul class="nav">
            <li class="nav-item">
                <Link class="nav-link active" aria-current="page" :href="route('home')" >Home</Link>
            </li>

            <li class="nav-item">
                <Link class="nav-link" :href="route('contact')">Contact</Link>
            </li>
            <li class="nav-item">
                <Link class="nav-link" :href="route('auth.register')">Register</Link>
            </li>

        </ul>
    </div>


</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>
