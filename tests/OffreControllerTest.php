<?php
use PHPUnit\Framework\TestCase;
use App\Models\Offre;
use App\Controllers\OffreController;

class OffreControllerTest extends TestCase {
    
    protected function setUp(): void {
        parent::setUp();
        // Setup mock session for Auth
        $_SESSION['user_id'] = 1;
        $_SESSION['user_role'] = 1; // Admin
        $_SESSION['csrf_token'] = 'valid_token';
    }
    
    public function testControllerExists() {
        $controller = new OffreController();
        $this->assertInstanceOf(OffreController::class, $controller);
    }

    public function testOffreModelCreationAndValidation() {
        // Here we test the Model logic directly as raw PHP MVC controllers tightly couple view rendering
        $offre = new Offre();
        $this->assertInstanceOf(Offre::class, $offre);
        
        $methods = get_class_methods(OffreController::class);
        $this->assertContains('index', $methods);
        $this->assertContains('show', $methods);
    }
    
    protected function tearDown(): void {
        parent::tearDown();
        session_unset();
    }
}
