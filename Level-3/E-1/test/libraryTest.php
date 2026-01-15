<?php
    declare(strict_types=1);
    
    require_once __DIR__ . '/../src/library.php';
    require_once __DIR__ . '/../src/book.php';
    use PHPUnit\Framework\TestCase;

    class LibraryTest extends TestCase {

        private Library $library;

        protected function setUp() : void {

            $this->library = new Library();

            $this->library->addBook(new Book('El fin de la eternidad', 'Isaac Asimov', 9788497933537, 'Ciencia ficción', 288));
            $this->library->addBook(new Book('La esfera luminosa', 'Cixin Liu', 9788417347338, 'Ciencia ficción', 464));
            $this->library->addBook(new Book('Los Límites De La Fundación', 'Isaac Asimov', 9788497594349, 'Ciencia ficción', 523));
            $this->library->addBook(new Book('Diez negritos', 'Agatha Christie', 9788467045390, 'Novela negra', 232));
            $this->library->addBook(new Book('Sapiens', 'Yuval Noah Harari', 9788466347518, 'Ensayo', 496));
        }

        public function testAddBook() : void {

            $this->library->addBook(new Book('Matilda', 'Roal Dahl', 9780140327595, 'Juvenil', 240));

            $this->assertCount(6, $this->library->listBooks());
        }


        public function testDeleteBookByTitle() : void {

            $this->library->deleteBookByTitle('Sapiens');

            $titles = array_map(
                fn($book) => $book->getTitle(),
                $this->library->listBooks()
            );

            $this->assertNotContains('Sapiens', $titles);
        }
        
        public function testDeleteBookByIsbn() : void {

            $this->library->deleteBookByIsbn(9788497933537);

            $isbns = array_map(
                fn($book) => $book->getIsbn(),
                $this->library->listBooks()
            );

            $this->assertNotContains(9788497933537, $isbns);
        }


        public function testEditBookByTitle() : void {

            $actualTitle = 'Sapiens';
            $newTitle = 'Sapiens, de hombres a dioses';
            
            $this->library->editBookByTitle($actualTitle, $newTitle);

            $titles = array_map(
                fn($book) => $book->getTitle(),
                $this->library->listBooks()
            );

            $this->assertNotContains($actualTitle, $titles);
            $this->assertContains($newTitle, $titles);
        }

        public function testEditBookByIsbn() : void {

            $actualIsbn = 9788466347518;
            $newIsbn = 9788466347519;
            
            $this->library->editBookByIsbn($actualIsbn, $newIsbn);

            $isbns = array_map(
                fn($book) => $book->getIsbn(),
                $this->library->listBooks()
            );

            $this->assertNotContains($actualIsbn, $isbns);
            $this->assertContains($newIsbn, $isbns);
        }

        
        public function testSearchByTitle() : void {
            
            $search = $this->library->searchByTitle('Diez negritos');

            $this->assertSame($this->library->listBooks()[3], $search);
        }
        
        public function testSearchByGenre() : void {

            $search = $this->library->searchByGenre('Ciencia ficción');

            $this->assertCount(3, $search);
        }

        public function testSearchByIsbn() : void {

            $search = $this->library->searchByIsbn(9788497933537);

            $this->assertSame($this->library->listBooks()[0], $search);
        }

        public function testSearchByAuthor() : void {
        
            $search = $this->library->searchByAuthor("Isaac Asimov");

            $this->assertCount(2, $search);
        }


        public function testReturnBigBook() : void {

            $return1 = $this->library->returnBigBook(9788497594349);
            $return2 = $this->library->returnBigBook(9788467045390);

            $this->assertSame("Gracias por devolver el libro", $return1);
            $this->assertSame("No es un libro de más de 500 páginas", $return2);
        }
    }
?>