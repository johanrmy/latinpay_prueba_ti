<?php
require_once 'Person.php';

Class TreeFamily {
    public $members = []; // Array asociativo: id => Persona

    public function __construct()
    {
        $this->members = [];
    }

    public function addMember($id, $name) {
        if (isset($this->members[$id])) {
            throw new Exception("Ya existe un miembro con ID: {$id}");
        }
        $this->members[$id] = new Person($id, $name);
        return $this->members[$id];
    }

    public function relateParentChild($parentId, $childId) {
        if (!isset($this->members[$parentId]) || !isset($this->members[$childId])) {
            throw new Exception("ID de padre o hijo no encontrado.");
        }
        $parent = $this->members[$parentId];
        $child = $this->members[$childId];

        if ($parent->id === $child->id) {
            throw new Exception("Una persona no puede ser su propio padre.");
        }

        // si el hijo ya tiene padre, eliminar la relación anterior
        if ($child->parent !== null && $child->parent->id !== $parent->id) {
            $child->parent->removeChild($child->id);
        }

        // agregar el hijo al nuevo padre
        $parent->addChild($child);
    }

    public function removeMember($id) {
        if (!isset($this->members[$id])) {
            return false;
        }

        $member = $this->members[$id];

        // obtener todos los descendientes
        $descendants = [];
        $this->getDescendants($member, $descendants);

        // eliminar descendientes
        foreach ($descendants as $descendant) {
            unset($this->members[$descendant->id]);
        }

        // si tiene padre, eliminar la relación
        if ($member->parent !== null) {
            $member->parent->removeChild($id);
        }

        // eliminar el miembro
        unset($this->members[$id]);
        return true;
    }

    public function moveSubtree($newParentId, $subtreeRootId) {
        if (!isset($this->members[$newParentId]) || !isset($this->members[$subtreeRootId])) {
            throw new Exception("ID de nuevo padre o raíz del subárbol no encontrado.");
        }

        $newParent = $this->members[$newParentId];
        $subtreeRoot = $this->members[$subtreeRootId];

        if ($newParent->id === $subtreeRoot->id) {
            throw new Exception("Una persona no puede ser su propio padre.");
        }

        // Verificar que no se está moviendo a un descendiente
        $descendants = [];
        $this->getDescendants($subtreeRoot, $descendants);
        foreach ($descendants as $descendant) {
            if ($descendant->id === $newParent->id) {
                throw new Exception("No se puede mover un subárbol a uno de sus propios descendientes.");
            }
        }

        // si el subárbol tiene padre, eliminar la relación
        if ($subtreeRoot->parent !== null) {
            $subtreeRoot->parent->removeChild($subtreeRoot->id);
        }

        // agregar los hijos al nuevo padre
        $newParent->addChild($subtreeRoot);
    }

    public function dfsTree($startId = null) {
    $result = [];
   
    if ($startId === null) {
        foreach ($this->members as $member) {
            if ($member->parent === null) {
                $this->dfsHelper($member, $result);
            }
        }
    } else {
        // Validar solo cuando tenemos un ID específico
        if (!isset($this->members[$startId])) {
            throw new Exception("ID de inicio no encontrado.");
        }
        $this->dfsHelper($this->members[$startId], $result);
    }
    return $result;
    }

    public function bfsTree($startId = null)
    {
        $result = [];
        $queue = [];

        if ($startId === null) {
            foreach ($this->members as $member) {
                if ($member->parent === null) {
                    $queue[] = $member;
                }
            }
        } else {
            if (!isset($this->members[$startId])) {
                throw new Exception("ID de inicio no encontrado.");
            }
            $queue[] = $this->members[$startId];
        }

        // recorrer y agregar hijos por nivel
        while (!empty($queue)) {
            $current = array_shift($queue);
            $result[] = $current;
            foreach ($current->children as $child) {
                $queue[] = $child; // añadir a la cola
            }
        }

        return $result;
    }

    public function findMember($id) {
        return isset($this->members[$id]) ? $this->members[$id] : null;
    }



    /**
     * uso de memo para evitar calcular nuevamente profundidad de hijos segun parametro
    */
    public function calculateMaximumDepth() {
        $maxDepth = 0;
        $memo = [];
        foreach ($this->members as $member) {
            if ($member->parent === null) {
                $depth = $this->calculateDepthHelper($member, $memo);
                $maxDepth = max($maxDepth, $depth);
            }
        }
        return $maxDepth;
    }


    /**
     * uso de memo para evitar calcular nuevamente el conteo de hijos segun parametro
    */
    public function countDescendants($id) {
        if (!isset($this->members[$id])) {
            return 0;
        }
        
        $memo = [];
        
        if (isset($memo[$id])) {
            return $memo[$id];
        }
        
        $total = $this->countDescendantsHelper($this->members[$id], $memo);
        
        // guardar en cache para futuras consultas
        $memo[$id] = $total;
        
        return $total;
    }

    public function printTree($startId = null) {
        if ($startId === null) {
            $roots = [];
            foreach ($this->members as $member) {
                if ($member->parent === null) {
                    $roots[] = $member;
                }
            }
            $count = count($roots);
            foreach ($roots as $i => $root) {
                $isLast = ($i === $count - 1);
                $this->printSubtree($root, "", $isLast);
            }
        } else {
            if (!isset($this->members[$startId])) {
                throw new Exception("ID de inicio no encontrado.");
            }
            $this->printSubtree($this->members[$startId], "", true);
        }
    }
    
    private function printSubtree(Person $person, $prefix, $isLastChild) {
        echo $prefix;
        echo $isLastChild ? "└── " : "├── ";
        echo $person->name . " (ID: " . $person->id . ")\n";

        $children = $person->children;
        $count = count($children);

        foreach ($children as $i => $child) {
            $isLast = ($i === $count - 1);
            $newPrefix = $prefix . ($isLastChild ? "    " : "│   ");
            $this->printSubtree($child, $newPrefix, $isLast);
        }
    }


    private function countDescendantsHelper($person, &$memo) {
        if (isset($memo[$person->id])) {
            return $memo[$person->id];
        }
        
        // contar hijos directos
        $total = count($person->children); 
        
        // conteo profundo de los hijos (recursividad)
        foreach ($person->children as $child) {
            $total += $this->countDescendantsHelper($child, $memo);
        }
        
        // guardar resultado antes de retornar
        $memo[$person->id] = $total;
        
        return $total;
    }

    private function calculateDepthHelper($person, &$memo = []) {
        // memorizar id no existente
        if (isset($memo[$person->id])) {
            return $memo[$person->id];
        }

        // si no hay hijos retorna una unidad del padre
        if (empty($person->children)) {
            $memo[$person->id] = 1;
            return 1;
        }
        
        $maxChildDepth = 0;

        // calcular profundidad de los hijos (recursividad)
        foreach ($person->children as $child) {
            $childDepth = $this->calculateDepthHelper($child, $memo);
            if ($childDepth > $maxChildDepth) {
                $maxChildDepth = $childDepth;
            }
        }
        $memo[$person->id] = 1 + $maxChildDepth;
        return $memo[$person->id];
    }

    private function dfsHelper($person, &$result) {
        $result[] = $person;
        foreach ($person->children as $child) {
            $this->dfsHelper($child, $result);
        }
    }

    private function getDescendants(Person $person, &$descendants) {
        $descendants[] = $person;
        foreach ($person->children as $child) {
            $this->getDescendants($child, $descendants);
        }
    }

}
