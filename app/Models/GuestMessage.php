<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
#[Table("guest_messages")]
#[Fillable(['guest_name','attendance','message'])]

class GuestMessage extends Model
{
    //
}
