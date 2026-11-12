<?php

namespace App\Models;

use Model;

class Diagnosis extends Model
{
    public static $table = 'diagnoses';

    public $id;
    public $profile_id;
    public $predicted_class;
    public $confidence;
    public $probabilities;
    public $image_path;
    public $created_at;
    public $updated_at;

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getProbabilitiesArray()
    {
        if (empty($this->probabilities)) {
            return [];
        }
        if (is_array($this->probabilities)) {
            return $this->probabilities;
        }
        return json_decode($this->probabilities, true) ?? [];
    }

    public function getClassLabel()
    {
        $map = [
            'Normal' => 'Normal Sinus Rhythm',
            'Abnormal' => 'Abnormal ECG',
            'MI' => 'Myocardial Infarction (MI)',
            'History_MI' => 'History of Myocardial Infarction'
        ];
        return $map[$this->predicted_class] ?? $this->predicted_class;
    }

    public function getBadgeClass()
    {
        $map = [
            'Normal' => 'badge-prediction-normal',
            'Abnormal' => 'badge-prediction-abnormal',
            'History_MI' => 'badge-prediction-history-mi',
            'MI' => 'badge-prediction-mi'
        ];
        return $map[$this->predicted_class] ?? 'badge-prediction-normal';
    }
}
