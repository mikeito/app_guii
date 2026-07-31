<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currencies extends Model
{
    protected $fillable = ['currency_code', 'name_fr', 'name_en'];

    public function getNameFrAttribute()
    {
        return $this->attributes['name_fr'];
    }

    public function getNameEnAttribute()
    {
        return $this->attributes['name_en'];
    }

    public function setNameFrAttribute($value)
    {
        $this->attributes['name_fr'] = $value;
    }

    public function setNameEnAttribute($value)
    {
        $this->attributes['name_en'] = $value;
    }

    public function getFormattedNameFrAttribute()
    {
        return ucfirst($this->name_fr);
    }

    public function getFormattedNameEnAttribute()
    {
        return ucfirst($this->name_en);
    }

    public static function getCurrencies()
    {
        return [
            ["currency_code" => "EUR", "name_fr" => "Euro", "name_en" => "Euro"],
            ["currency_code" => "CNY", "name_fr" => "Yuan chinois", "name_en" => "Chinese Yuan"],
            ["currency_code" => "DZD", "name_fr" => "Dinar algérien", "name_en" => "Algerian Dinar"],
            ["currency_code" => "MYR", "name_fr" => "Ringgit malaisien", "name_en" => "Malaysian Ringgit"],
            ["currency_code" => "USD", "name_fr" => "Dollar des États-Unis", "name_en" => "United States Dollar"],
            ["currency_code" => "KRW", "name_fr" => "Won sud-coréen", "name_en" => "South Korean Won"],
            ["currency_code" => "JPY", "name_fr" => "Yen japonais", "name_en" => "Japanese Yen"],
            ["currency_code" => "INR", "name_fr" => "Roupie indienne", "name_en" => "Indian Rupee"],
            ["currency_code" => "TRY", "name_fr" => "Livre turque", "name_en" => "Turkish Lira"],
            ["currency_code" => "RUB", "name_fr" => "Rouble russe", "name_en" => "Russian Ruble"],
            ["currency_code" => "BRL", "name_fr" => "Real brésilien", "name_en" => "Brazilian Real"],
            ["currency_code" => "THB", "name_fr" => "Baht thaïlandais", "name_en" => "Thai Baht"],
            ["currency_code" => "VND", "name_fr" => "Dong vietnamien", "name_en" => "Vietnamese Dong"],
            ["currency_code" => "SGD", "name_fr" => "Dollar de Singapour", "name_en" => "Singapore Dollar"],
            ["currency_code" => "GBP", "name_fr" => "Livre sterling", "name_en" => "Pound Sterling"],
            ["currency_code" => "XAF", "name_fr" => "Franc CFA", "name_en" => "Central African CFA Franc"]
        ];
    }
}