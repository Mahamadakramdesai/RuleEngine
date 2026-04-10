<?php
class RuleAssignmentService
{
    private RuleAssignmentRepositoryInterface $repo;
    private RuleValidator $validator;
    public function __construct(RuleAssignmentRepositoryInterface $repo, RuleValidator $validator)
    {
        $this->repo = $repo;
        $this->validator = $validator;
    }

    public function Rules()
    {
        return $this->repo->getRules();
    }

    public function assignRule(array $data): void
    {        
        $this->validator->validate($data, $this->repo);
        $this->repo->insert($data);
    }

    public function getTree(int $groupId): array
    {
        $data = $this->repo->findByGroup($groupId);
        return $this->buildTree($data);
    }

    public function buildTree(array $elements, $parentId = null): array
    {
        $branch = [];
        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }

        return $branch;
    }

    public function getGroupRules(int $groupId): array
    {
        $assignments = $this->repo->findByGroup($groupId);
        return $this->buildTree($assignments);
    }

    public function editRule($data)
    {
       $this->validator->validate($data, $this->repo);
       return $this->repo->update($data);
    }

   public function DeleteRules($id)
   {
     return $this->repo->delete($id);
   }
}
