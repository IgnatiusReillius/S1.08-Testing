<?php
    declare(strict_types=1);

    class Book {
        public function __construct(
            public string $title,
            public string $author,
            public int $isbn,
            public string $genre,
            public int $pages
        ) {}

        public function getTitle() : string {
            return $this->title;
        }

        public function setTitle(string $newTitle) : void {
            $this->title = $newTitle;
        }
        
        public function getIsbn() : int {
            return $this->isbn;
        }

        public function setIsbn(int $newIsbn) : void {
            $this->isbn = $newIsbn;
        }

        public function getPages() : int {
            return $this->pages;
        }
    }
?>