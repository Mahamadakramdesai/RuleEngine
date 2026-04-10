<?php
class RuleValidator
{
    public function validate(array $data, RuleAssignmentRepositoryInterface $repo): void
    {
        if ($data['tier'] > 3) {
            throw new Exception("Max 3 tiers allowed");
        }

        if ($data['parent_id'] !== null) {
            if ($repo->existUnderParent($data['parent_id'],$data['rule_id'])) {
                throw new Exception("Duplicate rule under same parent");
            }
        }    

        
    }
}
