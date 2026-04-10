<template>
  <div>

    <h2>Rule Engine</h2>

    <!-- Group -->
    <select v-model="groupId" @change="loadData">
      <option value="1">Group 1</option>
      <option value="2">Group 2</option>
    </select>

    <!-- TREE -->
    <ul>
      <TreeNode v-for="node in tree" :key="node.id" :node="node" @refresh="loadData" @edit="setEdit"   @delete="handleDelete" />

    </ul>

    <!-- FORM -->
    <RuleForm :nodes="tree" :rules="rules" :groupId="groupId" :editData="editData" @refresh="loadData" />

    <EditRuleModal v-if="showEditModal" :key="editData?.id" :editData="editData" :groupId="groupId" 
      :nodes="tree" @refresh="loadData" @close="closeEdit" />

  </div>

</template>

<script setup>
import { ref, onMounted,provide } from 'vue';
import TreeNode from './components/TreeNode.vue';
import RuleForm from './components/RuleForm.vue';
import { getRules, getMainRules,deleteRule } from './services/api';
import EditRuleModal from './components/EditRuleModal.vue';
const groupId = ref(1);
const tree = ref([]);
const rules = ref([]);

const showEditModal = ref(false);
const editData = ref(null);

const closeEdit = () => {
  showEditModal.value = false;
  editData.value = null;
};



const loadData = async () => {
  const res = await getRules(groupId.value);
  tree.value = res.data || [];

};
provide('rules', rules);
const loadRuledata = async () => {
  const resRules = await getMainRules();
  rules.value = resRules.data || [];
}


const setEdit = (node) => {
  editData.value = node;
  showEditModal.value = true;
};

const handleDelete = async (node) => {
  if (!confirm('Delete this rule?')) return;

  const res = await deleteRule(node.id);

  if (res.status === 'success') {
    loadData();
  } else {
    alert(res.message);
  }
};

onMounted(() => { loadData(); loadRuledata(); });
</script>
