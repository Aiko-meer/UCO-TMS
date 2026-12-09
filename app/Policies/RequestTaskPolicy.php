<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

/**
 * Who may do what to a request (task) once they are logged in.
 *
 * The role middleware in routes/web.php decides who can open a PAGE.
 * This policy decides who can change a specific REQUEST, so typing another
 * person's request ID into a URL gets a 403.
 *
 *   supervise : assign / reassign, approve, deny, delete (supervisors only)
 *   work      : change the status of a request (supervisors, or the team
 *               member the request is assigned to)
 *   take      : pick up a request (supervisors, or a team member when the
 *               request is unassigned or already theirs)
 *
 * The $request argument is the request model, or its class name when the
 * check is made before the request is loaded (for example in destroy()).
 */
class RequestTaskPolicy
{
    /** Can manage every request on the forms their pages can open */
    private const SUPERVISORS = ['admin', 'superadmin', 'creative_admin', 'content_admin'];

    /** Can only work on requests assigned to them */
    private const TEAM = ['creative_team', 'content_team'];

    public function supervise(User $user, $request = null): Response
    {
        return $this->isSupervisor($user)
            ? Response::allow()
            : Response::deny('Only a supervisor can do this.');
    }

    public function work(User $user, $request = null): Response
    {
        if ($this->isSupervisor($user)) {
            return Response::allow();
        }

        if (in_array($user->user_type, self::TEAM, true) && $this->isAssignedTo($request, $user)) {
            return Response::allow();
        }

        return Response::deny('This request is not assigned to you.');
    }

    public function take(User $user, $request = null): Response
    {
        if ($this->isSupervisor($user)) {
            return Response::allow();
        }

        if (in_array($user->user_type, self::TEAM, true) && filled($user->employee_id)) {
            $current = $request instanceof Model ? (string) ($request->produce ?? '') : null;

            if ($current === '' || $current === (string) $user->employee_id) {
                return Response::allow();
            }
        }

        return Response::deny('This request is already taken by someone else.');
    }

    private function isSupervisor(User $user): bool
    {
        return in_array($user->user_type, self::SUPERVISORS, true);
    }

    private function isAssignedTo($request, User $user): bool
    {
        return $request instanceof Model
            && filled($user->employee_id)
            && (string) ($request->produce ?? '') === (string) $user->employee_id;
    }
}
