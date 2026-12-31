<?php
namespace app\models;

use yii\db\ActiveRecord;
use yii\db\Expression;

class LoginAttempts extends ActiveRecord
{
    public static function tableName()
    {
        return 'login_attempts';
    }

    /**
     * Menghitung jumlah gagal login dalam X menit terakhir
     */
    public static function countRecentFailures(string $username, string $ip, int $minutes = 10): int
    {
        // Gunakan jam database yang juga mengisi attempted_at.
        $since = new Expression('DATE_SUB(CURRENT_TIMESTAMP, INTERVAL :minutes MINUTE)', [':minutes' => $minutes]);

        return (int) self::find()
            ->where(['username' => $username, 'ip_address' => $ip])
            ->andWhere(['>=', 'attempted_at', $since])
            ->count();
    }
}
