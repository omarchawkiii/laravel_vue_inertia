<template>
    <div class="mb-3">
        <label :for="id" class="form-label">{{ label }}</label>
        <input :type="type" :class="{ 'form-control': true, 'input-error': message }" :id="id" :placeholder="label" v-model="model">
        <small class="invalid-feedback" v-if="message">{{ message }}</small>
    </div>
</template>

<script setup>

    defineProps({
        label: String,
        type: String,
        id: String,
        message:String
    })

    const model = defineModel({
        type: null ,
        required: true
    })

</script>

<style>
.invalid-feedback
{
    display: block;
}
.input-error
{
    border-color: #dc3545 ;
}
</style>
