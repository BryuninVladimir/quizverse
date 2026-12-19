<?php

declare(strict_types=1);

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property string $role
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const STATUS_ACTIVE   = 10;
    public const STATUS_INACTIVE = 0;
    public const STATUS_DELETED  = -1;

    public const ROLE_USER    = 'user';
    public const ROLE_PREMIUM = 'premium';
    public const ROLE_MANAGER = 'manager';
    public const ROLE_ADMIN   = 'admin';

    /**
     * Вес роли: чем больше, тем больше прав.
     */
    private const ROLE_WEIGHTS = [
        self::ROLE_USER    => 10,
        self::ROLE_PREMIUM => 20,
        self::ROLE_MANAGER => 30,
        self::ROLE_ADMIN   => 40,
    ];

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public function rules(): array
    {
        return [
            [['username', 'email'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            [['username'], 'unique'],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['role'], 'in', 'range' => array_keys(self::roles())],
            [['role'], 'default', 'value' => self::ROLE_USER],
            [['status', 'created_at', 'updated_at'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'username' => 'Имя пользователя',
            'email' => 'Email',
            'role' => 'Роль',
            'status' => 'Статус',
        ];
    }

    // ============================================
    // РОЛИ
    // ============================================

    public static function roles(): array
    {
        return [
            self::ROLE_USER    => 'Пользователь',
            self::ROLE_PREMIUM => 'Премиум',
            self::ROLE_MANAGER => 'Менеджер',
            self::ROLE_ADMIN   => 'Администратор',
        ];
    }

    public function getRoleLabel(): string
    {
        return self::roles()[$this->role] ?? $this->role;
    }

    public function getRoleWeight(): int
    {
        return self::ROLE_WEIGHTS[$this->role] ?? 0;
    }

    /** Иерархическая проверка: роль пользователя >= указанной. */
    public function hasRoleAtLeast(string $role): bool
    {
        return $this->getRoleWeight() >= (self::ROLE_WEIGHTS[$role] ?? PHP_INT_MAX);
    }

    public function isUser(): bool    { return $this->role === self::ROLE_USER; }
    public function isPremium(): bool { return $this->role === self::ROLE_PREMIUM; }
    public function isManager(): bool { return $this->role === self::ROLE_MANAGER; }
    public function isAdmin(): bool   { return $this->role === self::ROLE_ADMIN; }

    public function canManageQuizzes(): bool
    {
        return $this->hasRoleAtLeast(self::ROLE_MANAGER);
    }

    public function canAccessAdminPanel(): bool
    {
        return $this->hasRoleAtLeast(self::ROLE_MANAGER);
    }

    public function hasPremiumFeatures(): bool
    {
        return $this->hasRoleAtLeast(self::ROLE_PREMIUM);
    }

    // ============================================
    // IDENTITY
    // ============================================

    public static function findIdentity($id): static|null
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null): static|null
    {
        return null;
    }

    public static function findByUsername(string $username): static|null
    {
        return static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
    }

    public function getId(): int|string
    {
        return $this->id;
    }

    public function getAuthKey(): string|null
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->auth_key === $authKey;
    }

    // ============================================
    // ПАРОЛЬ
    // ============================================

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
}
