<template>

    <Head>
        <title> Register</title>
        <meta head-key="description" name="description" content="Description" />
    </Head>
    <h1>Register </h1>
    <form action="" @submit.prevent="submit">
        <InputText
            label="name"
            type="text"
            id="name"
            v-model="form.name"
            :message="form.errors.name"  />

        <InputText
            label="Email address"
            type="email"
            id="email"
            v-model="form.email"
            :message="form.errors.email"  />


        <InputText
            label="Password"
            type="password"
            id="password"
            v-model="form.password"
            :message="form.errors.password"
             />

        <InputText
            label="Confirm Password"
            type="password"
            id="password_confirmation"
            v-model="form.password_confirmation" />

        <button :disabled="form.processing" type="submit" class="btn btn-primary">Submit</button>
    </form>
</template>

<script setup>
import { reactive,  } from "vue";
import { router, useForm } from '@inertiajs/vue3';

import InputText from '../../Components/Forms/InputText.vue';
const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null
})


const submit = () => {
    form.post(route('auth.register'),{
        onError:() => form.reset('password', 'password_confirmation')
    });
}

</script>
