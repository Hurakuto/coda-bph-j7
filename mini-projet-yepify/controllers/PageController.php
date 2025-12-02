<?php

class PageController{

    public function home(): void {
        require 'templates/home.phtml';
    }
    
    public function index(): void {
        require "templates/tarifs.phtml";
    }
}