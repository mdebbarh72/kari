<?php

namespace Ycode\Kari\Core;

class Request
{
    private ?array $post= null;
    private ?array $get= null;
    private ?array $files= null;

    public function __construct(?array $post=null, ?array $get=null, ?array $files=null)
    {
        $this->post= $post;
        $this->get= $get;
        $this->files= $files;
    }

}

?>