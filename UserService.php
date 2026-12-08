<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash; // Если нужно хешировать пароль

class UserService
{
    /**
     * Создание нового пользователя (студента).
     */
    public function store(array $data): User
    {
        // Если пароль передается, его нужно захешировать (Laravel обычно делает это через casts, 
        // но если нет, то добавляем Hash::make($data['password']))
        return User::create($data);
    }

    /**
     * Получение списка студентов с пагинацией.
     */
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        // Временно выбираем всех пользователей, если нет поля role
        // Если есть роль, используй: return User::where('role', 'student')->paginate($perPage);
        return User::paginate($perPage);
    }

    /**
     * Поиск записи по ID с выбросом исключения (404).
     */
    public function getById(int $id): User
    {
        return User::findOrFail($id);
    }

    /**
     * Обновление данных пользователя.
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Удаление пользователя.
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }
}