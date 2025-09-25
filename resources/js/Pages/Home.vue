<template>

    <Head>
        <title> Home</title>
        <meta head-key="description" name="description" content="Description" />
    </Head>
        <h1>Home </h1>
        Bonjour {{ props.username }}
</template>

<script setup >

 const props = defineProps({
    username : String,
    Password : String
 })
</script>
