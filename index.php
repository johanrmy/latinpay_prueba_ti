<?php
require_once 'classes/TreeFamily.php';

try {
    echo "=== SISTEMA DE ÁRBOL GENEALÓGICO (MASCOTAS) ===\n\n";
    
    // Crear el árbol genealógico
    $tree = new TreeFamily();
    
    // 1. Crear 12 mascotas (mezcla de perros y gatos)
    echo "1. Creando miembros...\n";
    $tree->addMember(1, "Rocky");
    $tree->addMember(2, "Luna");
    $tree->addMember(3, "Max");
    $tree->addMember(4, "Mia");
    $tree->addMember(5, "Thor");
    $tree->addMember(6, "Nala");
    $tree->addMember(7, "Simba");
    $tree->addMember(8, "Bella");
    $tree->addMember(9, "Toby");
    $tree->addMember(10, "Chloe");
    $tree->addMember(11, "Coco");
    $tree->addMember(12, "Loki");

    // 2. Establecer relaciones familiares
    echo "2. Estableciendo relaciones...\n";
    $tree->relateParentChild(1, 3);   // Rocky -> Max
    $tree->relateParentChild(2, 4);   // Luna -> Mia
    $tree->relateParentChild(3, 5);   // Max -> Thor
    $tree->relateParentChild(3, 9);   // Max -> Toby
    $tree->relateParentChild(4, 6);   // Mia -> Nala
    $tree->relateParentChild(5, 7);   // Thor -> Simba
    $tree->relateParentChild(5, 8);   // Thor -> Bella
    $tree->relateParentChild(5, 11);  // Thor -> Coco
    $tree->relateParentChild(9, 10);  // Toby -> Chloe
    $tree->relateParentChild(9, 12);  // Toby -> Loki

    // 3. Imprimir árbol
    echo "\n3. Estructura del árbol:\n";
    $tree->printTree();
    
    // 4. DFS
    echo "\n4. Recorrido en profundidad (DFS):\n";
    $personasDFS = $tree->dfsTree();
    foreach ($personasDFS as $persona) {
        echo "- " . $persona->name . " (ID: " . $persona->id . ")\n";
    }

    // 5. BFS
    echo "\n5. Recorrido en anchura (BFS):\n";
    $personasBFS = $tree->bfsTree();
    foreach ($personasBFS as $persona) {
        echo "- " . $persona->name . " (ID: " . $persona->id . ")\n";
    }

    // 6. Buscar un miembro
    echo "\n6. Búsquedas:\n";
    $simba = $tree->findMember(7);
    echo "Persona con ID 7: " . ($simba ? $simba->name : "No encontrada") . "\n";
    $mia = $tree->findMember(4);
    echo "Persona con ID 4: " . ($mia ? $mia->name : "No encontrada") . "\n";

    // 7. Cálculos avanzados
    echo "\n7. Cálculos avanzados:\n";
    echo "Profundidad máxima del árbol: " . $tree->calculateMaximumDepth() . "\n";
    echo "Descendientes de Max: " . $tree->countDescendants(3) . "\n";
    echo "Descendientes de Thor: " . $tree->countDescendants(5) . "\n";

    // 8. Mover subárbol
    echo "\n8. Operaciones:\n";
    echo "Moviendo a Mia (ID 4) bajo Max (ID 3)...\n";
    $tree->moveSubtree(3, 4);
    $tree->printTree();

    // 9. Eliminar subárbol
    echo "\n9. Eliminando subárbol de Toby (ID 9)...\n";
    $tree->removeMember(9);
    echo "Árbol después de eliminar:\n";
    $tree->printTree();
    
    echo "\n=== SISTEMA COMPLETADO EXITOSAMENTE ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
