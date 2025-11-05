<script setup>

</script>

<template>
<div>
    {{ $page.props }}
    <div v-if="$page.props.auth.user">
        <Link :href="route('logout')" method="post" as="button" type="button">logout</Link>
    </div>
    <div v-else>
        role tidak terdeteksi
    </div>
</div>
</template>