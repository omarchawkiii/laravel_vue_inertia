<template>
    <Head>
        <title> Contact</title>
        <meta head-key="description" name="description" content="Description" />
    </Head>
    <h1>Contact </h1>
    COntac {{ props.username }}
</template>

<script setup >
import Layout from "../Layouts/Contact.vue";


defineOptions ({
    layout: Layout
})
 const props = defineProps({
    username : String,
    Password : String
 })
</script>
