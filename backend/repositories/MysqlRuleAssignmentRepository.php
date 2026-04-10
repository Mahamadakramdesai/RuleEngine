<?php
require_once __DIR__ . '/../interfaces/RuleAssignmentRepositoryInterface.php';
class MysqlRuleAssignmentRepository implements RuleAssignmentRepositoryInterface
{
    private PDO $db;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getRules(): array
    {
        $stmt = $this->db->prepare("select * from rules");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert(array $data): void
    {
        $stm = $this->db->prepare("insert into rule_assignments (rule_group_id,rule_id,parent_id,tier) values(?,?,?,?)");
        $stm->execute([
            $data['group_id'],
            $data['rule_id'],
            $data['parent_id'],
            $data['tier']
        ]);
    }


    public function update(array $data): bool
    {

        $sql = "UPDATE rule_assignments 
        SET parent_id = ?, 
            tier = ? ,rule_group_id = ?, rule_id = ?
        WHERE id=?";

        $stm = $this->db->prepare($sql);

        return $stm->execute([
            $data['parent_id'],
            $data['tier'],
            $data['group_id'],
            $data['rule_id'],
            $data['id']
        ]);
    }

    public function existUnderParent(int $parentId, int $ruleId): bool
    {
        $stm = $this->db->prepare("select count(*) from rule_assignments where parent_id=? AND rule_id=?");
        $stm->execute([$parentId, $ruleId]);
        return $stm->fetchColumn() > 0;
    }

    public function findByGroup(?int $groupId = null): array
    {
        $sql = "
        SELECT ra.id, ra.parent_id, ra.tier, r.name, r.type, ra.rule_group_id
        FROM rule_assignments ra
        JOIN rules r ON r.id = ra.rule_id";

        $params = [];

        if (!empty($groupId)) {
            $sql .= " WHERE ra.rule_group_id = ? ";
            $params[] = $groupId;
        }

        $sql .= " ORDER BY ra.rule_group_id, ra.tier ASC, ra.id ASC ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id): bool
    {
        $checkSql = "SELECT COUNT(*) FROM rule_assignments 
                 WHERE parent_id = ?";

        $checkStm = $this->db->prepare($checkSql);
        $checkStm->execute([$id]);

        if ($checkStm->fetchColumn() > 0) {
            // It is a parent, so we refuse to delete
            return false;
        }

        // 2. Proceed with deletion
        $sql = "DELETE FROM rule_assignments WHERE id = ?";
        $stm = $this->db->prepare($sql);

        return $stm->execute([$id]);
    }
}
