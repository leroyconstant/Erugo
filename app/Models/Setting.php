<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $hidden = ['previous_value'];

    protected $fillable = ['key', 'value', 'previous_value', 'group'];
    public static function forResponse(iterable $settings): array
    {
        $response = [];
        foreach ($settings as $setting) {
            $data = $setting->toArray();
            if ($setting->key === 'smtp_password') {
                $data['is_set'] = (string) $setting->value !== '';
                $data['value'] = '';
            }
            $response[] = $data;
        }
        return $response;
    }
}
