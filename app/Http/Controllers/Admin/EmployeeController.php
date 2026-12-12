<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\TeamCategory;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    use HandlesUploads;

    public function index(Request $request)
    {
        $categories = TeamCategory::withCount('employees')
            ->orderBy('sort_order')->orderBy('name')->get();

        $active = $this->categoryFilter($request)['category'] ?? null;

        $employees = Employee::with('category')
            ->when($active === 'none', fn ($q) => $q->whereNull('team_category_id'))
            ->when(is_numeric($active), fn ($q) => $q->where('team_category_id', (int) $active))
            ->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.employees.index', [
            'employees'     => $employees,
            'categories'    => $categories,
            'active'        => $active,
            'total'         => Employee::count(),
            'uncategorized' => Employee::whereNull('team_category_id')->count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.employees.create', ['categories' => $this->categories(), 'filter' => $this->categoryFilter($request)]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        unset($data['photo']);

        $this->saveWithUploads(new Employee, $data, [
            'photo_path' => [$request->file('photo'), 'employees', 'photo'],
        ]);

        return redirect()->route('admin.employees.index', $this->categoryFilter($request))->with('status', 'Team member added.');
    }

    public function edit(Request $request, Employee $employee)
    {
        return view('admin.employees.edit', [
            'employee'   => $employee,
            'categories' => $this->categories(),
            'filter'     => $this->categoryFilter($request),
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validateData($request);
        unset($data['photo']);

        $this->saveWithUploads($employee, $data, [
            'photo_path' => [$request->file('photo'), 'employees', 'photo'],
        ]);

        return redirect()->route('admin.employees.index', $this->categoryFilter($request))->with('status', 'Team member updated.');
    }

    public function destroy(Request $request, Employee $employee)
    {
        if (! $this->deleteWithUpload($employee, 'photo_path', 'employees')) {
            return redirect()->route('admin.employees.index', $this->categoryFilter($request))
                ->with('status', $employee->name . ' is a fixed team member and cannot be deleted.');
        }


        return redirect()->route('admin.employees.index', $this->categoryFilter($request))->with('status', 'Team member removed.');
    }

    private function categoryFilter(Request $request): array
    {
        $category = $request->query('category');

        return $category === 'none' || (is_string($category) && ctype_digit($category))
            ? ['category' => $category]
            : [];
    }

    private function categories()
    {
        return TeamCategory::orderBy('sort_order')->orderBy('name')->get();
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'name'             => 'required|string|max:120',
            'role'             => 'required|string|max:120',
            'team_category_id' => 'nullable|exists:team_categories,id',
            'bio'              => 'nullable|string|max:600',
            'linkedin_url'     => 'nullable|url|max:255',
            'x_url'            => 'nullable|url|max:255',
            'email'            => 'nullable|email|max:190',
            'sort_order'       => 'nullable|integer|min:0',
            'photo'            => 'nullable|image|max:4096',
        ]);

        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] ??= 0;
        }

        return $data;
    }
}
