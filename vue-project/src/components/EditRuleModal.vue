<template>
    <div class="modal">
        <div class="modal-content">

            <h3>Edit Rule</h3>

            <!-- RULE -->
            <select v-model="form.rule_id">
                <option value="">Select Rule</option>

                <option v-for="r in rules" :key="r.id" :value="Number(r.id)">
                    {{ r.name }}
                </option>
            </select>

            <select v-model="form.parent_id">
                <option :value="null">Root</option>

                <option v-for="node in validParents" :key="node.id" :value="Number(node.id)">
                    {{ node.name }} ({{ node.type }})
                </option>
            </select>

            <!-- Tier -->
            <select v-model="form.tier">
                <option v-for="i in 3" :key="i" :value="i">Tier {{ i }}</option>
            </select>

            <br /><br />

            <button @click="update" :disabled="loading">
                {{ loading ? 'Updating...' : 'Update' }}
            </button>

            <button @click="$emit('close')">Cancel</button>

            <!-- ERROR -->
            <p v-if="error" style="color:red">{{ error }}</p>

        </div>
    </div>
</template>

<script setup>
import { ref, watch, computed, inject } from 'vue';
import { updateRule } from '../services/api';
const rules = inject('rules', []);
const props = defineProps({
    editData: Object,
    groupId: Number,
    nodes: Array
});

const emit = defineEmits(['refresh', 'close']);

const form = ref({
    rule_id: '',
    parent_id: null,
    tier: 1
});

const error = ref('');
const loading = ref(false);

const flatten = (nodes = []) => {
    let result = [];

    nodes.forEach(node => {
        result.push(node);
        if (node.children?.length) {
            result = result.concat(flatten(node.children));
        }
    });

    return result;
};

const validParents = computed(() => {
    return flatten(props.nodes).filter(n => n.type !== 'decision');
});

watch(
    () => props.editData,
    (val) => {
        console.log("edit data", props.editData);
        if (!val) return;

        form.value = {
            rule_id: Number(val.rule_id ?? val.id), // fallback            
            tier: Number(val.tier) || 1,
            parent_id: val.parent_id ? Number(val.parent_id) : null,
        };
    },
    { immediate: true }
);

const update = async () => {
    error.value = '';
    loading.value = true;

    try {
        const res = await updateRule({
            id: props.editData.id,
            ...form.value,
            group_id: props.groupId
        });

        if (res.status === 'success') {
            emit('refresh');  // reload tree
            emit('close');    // close modal
        } else {
            error.value = res.message || 'Update failed'; // 
        }

    } catch (e) {
        error.value = 'Server error';
    }

    loading.value = false;
};
</script>
<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);

    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background: white;
    padding: 20px;
    width: 400px;
}
</style>