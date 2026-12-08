<?php

namespace Modules\Followup\Policies;

use Modules\Followup\Models\TaskAssignment;
use App\Models\User;

class TaskAssignmentPolicy
{
    /** مين يقدر يشوف قائمة التكليفات (كلهم، لكن كل واحد بيشوف نطاقه بس عبر visibleTasksQuery) */
    public function viewAny(User $user): bool
    {
        return $user->followupLevel() !== null;
    }

    public function view(User $user, TaskAssignment $task): bool
    {
        if (in_array($user->followupLevel(), ['admin', 'director', 'assignment_manager'], true)) {
            return true;
        }

        if ($user->followupLevel() === 'manager') {
            return $task->assignee_id === $user->id
                || in_array($task->assignee_id, $user->allSubordinateIds());
        }

        if ($user->followupLevel() === 'supervisor') {
            return $task->entity_id === $user->entity_id;
        }

        return $task->assignee_id === $user->id;
    }

    /** إضافة تكليف جديد - مسؤول التكليفات والإدارة العليا فقط */
    public function create(User $user): bool
    {
        return in_array($user->followupLevel(), ['admin', 'assignment_manager', 'director', 'staff'], true);
    }

    /**
     * تعديل بيانات التكليف بالكامل (الأولوية/المسؤول/الموعد النهائي/الجهة).
     * حسب اتفاقنا: الموظف + مسؤول التكليفات + المسؤول الإداري.
     */
    public function update(User $user, TaskAssignment $task): bool
    {
        if ($this->updateAll($user, $task)) {
            return true;
        }

        // الموظف صاحب التكليف يقدر يعدّل (الحالة/النسبة/الملاحظات - محكوم في الـ Request)
        return $task->assignee_id === $user->id;
    }

    /**
     * تعديل كل الحقول (مش بس الحالة/النسبة/الملاحظات).
     * الحقول دي مقصورة على الإدارة العليا ومسؤول التكليفات.
     */
    public function updateAll(User $user, TaskAssignment $task): bool
    {
        return in_array($user->followupLevel(), ['admin', 'assignment_manager', 'director'], true);
    }

    /** تحديث الحالة/النسبة/الملاحظات فقط - متاح لصاحب التكليف */
    public function updateStatus(User $user, TaskAssignment $task): bool
    {
        return $this->update($user, $task);
    }

    public function delete(User $user, TaskAssignment $task): bool
    {
        return in_array($user->followupLevel(), ['admin', 'assignment_manager'], true);
    }
}
