<?php

namespace App\Models\DTO;

class PaginationModel
{
    private int $totalElements;
    private int $totalPages;
    private int $page;
    private int $currentPage;
    private int $size;
    private int $start;
    private int $end;

    public function __construct(
        int $page = 1,
        int $size = 5,
        ?int $currentPage = null,
        ?int $totalElements = 0,
        ?int $totalPages = 0
    ) {
        $this->totalElements = $totalElements ?? 0;
        $this->totalPages = $totalPages ?? 0;
        $this->page = $page > 0 ? $page : 1;
        $this->currentPage = $currentPage ?? $this->page;
        $this->size = $size > 0 ? $size : 5;

        $this->start = 0;
        $this->end = 0;
        $this->calculerStartEnd();
    }

    public function getLimit(): int
    {
        return $this->size;
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->size;
    }

    public function getTotalElements(): int
    {
        return $this->totalElements;
    }

    public function setTotalElements(int $totalElements): void
    {
        $this->totalElements = $totalElements;
        $this->totalPages = $this->size > 0 ? (int)ceil($this->totalElements / $this->size) : 1;
        $this->calculerStartEnd();
    }

    public function getTotalPages(): int
    {
        return $this->totalPages;
    }

    public function setTotalPages(int $totalPages): void
    {
        $this->totalPages = $totalPages;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): void
    {
        $this->page = $page;
        $this->currentPage = $page;
        $this->calculerStartEnd();
    }

    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    public function setCurrentPage(int $currentPage): void
    {
        $this->currentPage = $currentPage;
        $this->page = $currentPage;
        $this->calculerStartEnd();
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function setSize(int $size): void
    {
        $this->size = $size;
        $this->calculerStartEnd();
    }

    public function setLimit(int $limit): void
    {
        $this->setSize($limit);
    }

    public function getStart(): int
    {
        return $this->start;
    }

    public function setStart(int $start): void
    {
        $this->start = $start;
    }

    public function getEnd(): int
    {
        return $this->end;
    }

    public function setEnd(int $end): void
    {
        $this->end = $end;
    }

    public function calculerStartEnd(): void
    {
        if ($this->totalElements === 0) {
            $this->start = 0;
            $this->end = 0;
            return;
        }

        $this->start = (($this->page - 1) * $this->size) + 1;

        $this->end = min(
            $this->page * $this->size,
            $this->totalElements
        );
    }
}
