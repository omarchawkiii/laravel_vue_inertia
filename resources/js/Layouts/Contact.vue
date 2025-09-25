<template>
    <Header style="background-color: red;"></Header>

    <main>
        <slot />

    </main>
</template>

<script setup>
import Header from "../Components/Header.vue"
</script>
