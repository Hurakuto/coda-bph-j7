<?php

class Router{

    public function __construct(){}

    public function handleRequest(array $get) : void {
        if(isset($get['route'])){
            
            if($get['route']==="a-propos"){
                $PC = new PageController();
                $PC->about();
            }

            else if($get['route']==="contact"){
                $PC = new PageController();
                $PC->contact();
            }

            else {
                $PC = new PageController();
                $PC->notFound();
            }
        }

        else {
            $PC = new PageController();
            $PC->home();
        }
    }
}