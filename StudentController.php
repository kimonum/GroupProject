<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use App\Http\Requests\Student\StoreRequest; // Нам понадобятся Request'ы
use App\Http\Requests\Student\UpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    // Внедряем сервис через конструктор
    public function __construct(
        private readonly UserService $userService
    ) {}

    // Список студентов
    public function index(): View
    {
        $students = $this->userService->getAllPaginated(10);
        return view('students.index', compact('students'));
    }

    // Форма создания
    public function create(): View
    {
        return view('students.create');
    }

    // Сохранение нового студента
    public function store(StoreRequest $request): RedirectResponse
    {
        $this->userService->store($request->validated());
        
        return redirect()->route('students.index')
            ->with('success', 'Студент успешно создан.');
    }

    // Просмотр одного студента
    public function show(User $student): View
    {
        // Неявное связывание модели (Route Model Binding) автоматически найдет User по ID
        return view('students.show', compact('student'));
    }

    // Форма редактирования
    public function edit(User $student): View
    {
        return view('students.edit', compact('student'));
    }

    // Обновление
    public function update(UpdateRequest $request, User $student): RedirectResponse
    {
        $this->userService->update($student, $request->validated());

        return redirect()->route('students.index')
            ->with('success', 'Данные студента обновлены.');
    }

    // Удаление
    public function destroy(User $student): RedirectResponse
    {
        $this->userService->delete($student);

        return redirect()->route('students.index')
            ->with('success', 'Студент удален.');
    }
}