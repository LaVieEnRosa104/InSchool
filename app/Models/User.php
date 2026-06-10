<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable;
    protected $fillable = [
        'nuptk', 'nama', 'password', 'role', 'wali_kelas'
    ];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array {
        return ['password' => 'hashed'];
    }
    public function username() {
        return 'nuptk';
    }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isGuru(): bool { return $this->role === 'guru'; }
}