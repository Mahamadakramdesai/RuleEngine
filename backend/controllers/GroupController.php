<?php
class GroupController
{
    private RuleAssignmentService $service;
    public function __construct(RuleAssignmentService $service)
    {
        $this->service = $service;
    }

    public function assign($data)
    {
        try {
            $this->service->assignRule($data);
            echo json_encode([
                'status' => 'success',
                'message' => 'Rule assigned successfully'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function view($groupId)
    {
        try {
            $data = $this->service->getGroupRules((int)$groupId);
            echo json_encode([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function edit($data)
    {
        $this->service->editRule($data);
        echo json_encode([
            'status' => 'success'
        ]);
    }

    public function delete($id)
    {
        $status = 'error';
        $message="cannot delete: This rule is a parent to other rules.";
        if ($this->service->DeleteRules($id)) {
            $status = 'success';
            $message='Deleted successfull';
        }
        echo json_encode([
            'status' =>  $status,
            'message' =>$message
        ]);
    }

    public function getMainRules()
    {
        try {
            $data = $this->service->Rules();
            echo json_encode([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
