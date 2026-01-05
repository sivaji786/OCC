<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class MasterData extends ResourceController
{
    protected $format = 'json';

    // Business Units
    public function getBusinessUnits()
    {
        $model = new \App\Models\BusinessUnitModel();
        return $this->respond($model->findAll());
    }

    public function createBusinessUnit()
    {
        $model = new \App\Models\BusinessUnitModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated(['message' => 'Business unit created', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function updateBusinessUnit($id)
    {
        $model = new \App\Models\BusinessUnitModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Business unit updated']);
        }
        return $this->fail($model->errors());
    }

    public function deleteBusinessUnit($id)
    {
        $model = new \App\Models\BusinessUnitModel();
        if ($model->delete($id)) {
            return $this->respondDeleted(['message' => 'Business unit deleted']);
        }
        return $this->failNotFound('Business unit not found');
    }

    // Project Types
    public function getProjectTypes()
    {
        $model = new \App\Models\ProjectTypeModel();
        return $this->respond($model->findAll());
    }

    public function createProjectType()
    {
        $model = new \App\Models\ProjectTypeModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated(['message' => 'Project type created', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function updateProjectType($id)
    {
        $model = new \App\Models\ProjectTypeModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Project type updated']);
        }
        return $this->fail($model->errors());
    }

    public function deleteProjectType($id)
    {
        $model = new \App\Models\ProjectTypeModel();
        if ($model->delete($id)) {
            return $this->respondDeleted(['message' => 'Project type deleted']);
        }
        return $this->failNotFound('Project type not found');
    }

    // Skills
    public function getSkills()
    {
        $model = new \App\Models\SkillModel();
        return $this->respond($model->findAll());
    }

    public function createSkill()
    {
        $model = new \App\Models\SkillModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated(['message' => 'Skill created', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function updateSkill($id)
    {
        $model = new \App\Models\SkillModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Skill updated']);
        }
        return $this->fail($model->errors());
    }

    public function deleteSkill($id)
    {
        $model = new \App\Models\SkillModel();
        if ($model->delete($id)) {
            return $this->respondDeleted(['message' => 'Skill deleted']);
        }
        return $this->failNotFound('Skill not found');
    }

    // Departments
    public function getDepartments()
    {
        $model = new \App\Models\DepartmentModel();
        return $this->respond($model->findAll());
    }

    public function createDepartment()
    {
        $model = new \App\Models\DepartmentModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated(['message' => 'Department created', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function updateDepartment($id)
    {
        $model = new \App\Models\DepartmentModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Department updated']);
        }
        return $this->fail($model->errors());
    }

    public function deleteDepartment($id)
    {
        $model = new \App\Models\DepartmentModel();
        if ($model->delete($id)) {
            return $this->respondDeleted(['message' => 'Department deleted']);
        }
        return $this->failNotFound('Department not found');
    }

    // Locations
    public function getLocations()
    {
        $model = new \App\Models\LocationModel();
        return $this->respond($model->findAll());
    }

    public function createLocation()
    {
        $model = new \App\Models\LocationModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated(['message' => 'Location created', 'id' => $model->getInsertID()]);
        }
        return $this->fail($model->errors());
    }

    public function updateLocation($id)
    {
        $model = new \App\Models\LocationModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Location updated']);
        }
        return $this->fail($model->errors());
    }

    public function deleteLocation($id)
    {
        $model = new \App\Models\LocationModel();
        if ($model->delete($id)) {
            return $this->respondDeleted(['message' => 'Location deleted']);
        }
        return $this->failNotFound('Location not found');
    }
}
