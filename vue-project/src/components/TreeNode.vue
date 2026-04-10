<template>
  <li>
    {{ node.name }} ({{ node.type }})
     <button @click="$emit('edit', node)">Edit</button>
    <button @click="$emit('delete', node)">Delete</button>
    <ul v-if="node.children && node.children.length">
      <TreeNode v-for="child in node.children" :key="child.id" :node="child" @edit="$emit('edit', $event)" @delete="$emit('delete', $event)" />
     
    </ul>
  </li>
</template>

<script setup>
defineProps({
  node: Object
});
defineEmits(['edit', 'delete']);
</script>