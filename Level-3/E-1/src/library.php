<?php
    declare(strict_types=1);

    class Library {
        private array $books = [];

        public function addBook($book) : void {
            $this->books[] = $book;
        }

        public function listBooks() : array {
            return $this->books;
        }

        
        public function deleteBookByTitle(string $titleToDelete) : void {
            foreach ($this->books as $index => $book) {
                if ($book->title == $titleToDelete){
                    unset($this->books[$index]);
                    ksort($this->books); 
                    return;
                }
            }
        }

        public function deleteBookByIsbn(int $isbnToDelete) : void {
            foreach ($this->books as $index => $book) {
                if ($book->isbn == $isbnToDelete){
                    unset($this->books[$index]);
                    ksort($this->books); 
                    return;
                }
            }
        }


        public function editBookByTitle(string $actualTitle, string $newTitle) : void {
            foreach($this->books as $book) {
                if($book->title == $actualTitle) {
                    $book->setTitle($newTitle);
                    return;
                }
            }
        }

        public function editBookByIsbn(int $actualIsbn, int $newIsbn) : void {
            foreach($this->books as $book) {
                if($book->isbn == $actualIsbn) {
                    $book->setIsbn($newIsbn);
                    return;
                }
            }
        }


        public function searchByTitle(string $searchedTitle) : ?Book {
            
            foreach($this->books as $book) {
                if($book->title == $searchedTitle) {
                    return $book;
                }
            }
            return null;
        }

        public function searchByGenre(string $searchedGenre) : ?array {
            
            $returnedArray = [];

            foreach($this->books as $book) {
                if($book->genre == $searchedGenre) {
                    $returnedArray[] = $book;
                }
            }

            if(!$returnedArray){
                return null;
            } else {
                return $returnedArray;
            }
        }

        public function searchByIsbn(int $searchedIsbn) : ?Book {
            
            foreach($this->books as $book) {
                if($book->isbn == $searchedIsbn) {
                    return $book;
                }
            }
            return null;
        }

        public function searchByAuthor(string $searchedAuthor) : ?array {

            $returnedArray = [];

            foreach($this->books as $book) {
                if($book->author == $searchedAuthor) {
                    $returnedArray[] = $book;
                }
            }

            if(!$returnedArray){
                return null;
            } else {
                return $returnedArray;
            }
        }


        public function returnBigBook(int $isbn) : string {
            $bigBooksPages = 500;
            $book = $this->searchByIsbn($isbn);
            if($book->getPages() > $bigBooksPages) {
                return "Gracias por devolver el libro";
            } else {
                return "No es un libro de más de 500 páginas";
            }
        }

    }
?>