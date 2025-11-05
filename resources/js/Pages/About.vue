<script setup>
    defineProps({
        user : String
    })
</script>

<template>
<div>
    About {{ $page.props.user }}
</div>
</template>