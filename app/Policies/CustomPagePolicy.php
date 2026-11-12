<?php

namespace App\Policies;

class CustomPagePolicy extends AreaPolicy
{
    protected string $area = 'content';
}
