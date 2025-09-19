<?php
class Person {
    public $id;
    public $name;
    public $children = [];
    public $parent;

    public function __construct($id, $name) {
        $this->id = $id;
        $this->name = $name;
    }

    public function addChild(Person $child) {
        foreach ($this->children as $existingChild) {
            if ($existingChild->id === $child->id) {
                return false;
            }
        }

        $this->children[] = $child;
        $child->parent = $this;
        return true;
    }

    public function removeChild($childId) {
        $this->children = array_filter($this->children, function($child) use ($childId) {
            if($child->id === $childId) {
                $child->parent = null;
                return false; 
            }
            return true;
        });
        $this->children = array_values($this->children);
        return true;
    }
}