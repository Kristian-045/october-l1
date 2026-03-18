<?php namespace AppLogger\Logger\Models;

use Model;
use October\Rain\Database\Traits\Validation;

/**
 * Log Model
 *
 * @link https://docs.octobercms.com/4.x/extend/system/models.html
 */
class Log extends Model
{
    use Validation;

    public $table = 'applogger_logger_logs';

    protected $fillable = [
        'name',
        'arrival',
        'late',
    ];

    public $rules = [
        'name' => 'required',
        'arrival' => 'required|date',
        'late' => 'required|boolean',
    ];

    protected $casts = [
        'arrival' => 'datetime',
        'late' => 'boolean',
    ];
}
