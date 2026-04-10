<template>
    <div>
        <h3>Add Rule</h3>

        <!-- Rule -->
        <select v-model="form.rule_id">
            <option disabled value="">Select Rule</option>
            <option v-for="r in rules" :key="r.id" :value="r.id">
                {{ r.name }} ({{ r.type }})
            </option>
        </select>

        <!-- Parent -->
        <select v-model="form.parent_id">
            <option :value="null">Root</option>

            <option v-for="node in validParents" :key="node.id" :value="node.id">
                {{ node.name }} ({{ node.type }})
            </option>
        </select>

        <!-- Tier -->
        <select v-model="form.tier">
            <option v-for="i in 3" :key="i" :value="i">Tier {{ i }}</option>
        </select>

        <button @click="submit">
            Add
        </button>
        <p v-if="error" style="color:red">{{ error }}</p>
        <p v-if="success" style="color:green">{{ success }}</p>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { assignRule } from '../services/api';

const props = defineProps({
    nodes: Array,
    rules: Array,
    groupId: Number,
    editData: Object
});
const emit = defineEmits(['refresh', 'close']);

const form = ref({
    rule_id: '',
    parent_id: null,
    tier: 1
});

const error = ref('');
const editMode = computed(() => !!props.editData);

const flatten = (nodes = []) => {   
    let result = [];

    nodes.forEach(node => {
        result.push(node);

        if (node.children && node.children.length) {
            result = result.concat(flatten(node.children));
        }
    });

    return result;
};

//  SMART VALIDATION
const validParents = computed(() => {
    const flat = flatten(props.nodes);

    return flat.filter(n => n.type !== 'decision'); // no children for decision
});

const success = ref('');

const submit = async () => {
    error.value = '';
    success.value = '';

    // Frontend validation
    if (!form.value.rule_id) {
        error.value = 'Please select a rule';
        return;
    }

    if (form.value.tier > 3) {
        error.value = 'Max 3 tiers allowed';
        return;
    }

    try {
        const res = await assignRule({
            ...form.value,
            group_id: props.groupId
        });

        console.log('API RESPONSE:', res); // debug

        if (res.status === 'success') {

            // Show success
            success.value = res.message || 'Rule added successfully';

            // Reset form
            form.value = {
                rule_id: '',
                parent_id: null,
                tier: 1
            };

            //  Refresh UI
            emit('refresh');

        } else {
            error.value = res.message || 'Something went wrong';
        }

    } catch (err) {
        console.error(err);
        error.value = 'Server error. Try again.';
    }
};

</script>