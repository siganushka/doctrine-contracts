UPGRADE FROM 1.2 to 1.3
=======================

Doctrine
--------

 * Deprecate `ResourceInterface` and `ResourceTrait`

   Both will be removed in 2.0. Declare the identifier directly within the
   entity instead:

   ```php
   use Doctrine\ORM\Mapping as ORM;

   #[ORM\Entity]
   class Product
   {
       #[ORM\Id]
       #[ORM\GeneratedValue]
       #[ORM\Column]
       private ?int $id = null;

       public function getId(): ?int
       {
           return $this->id;
       }
   }
   ```
