<?php
interface RuleAssignmentRepositoryInterface
{
    public function getRules():array;
    public function insert(array $data): void;
    public function update(array $data): bool;
    public function delete(int $id): bool;
    public function findByGroup(int $groupId): array;
    public function existUnderParent(int $parentId, int $ruleId):bool;
}
?>
