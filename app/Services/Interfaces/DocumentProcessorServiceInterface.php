<?php

namespace App\Services\Interfaces;

interface DocumentProcessorServiceInterface
{
    /**
     * Trigger async processing pipeline for a document.
     *
     * @param int $documentId
     * @return void
     */
    public function triggerProcessing(int $documentId): void;

    /**
     * Retry processing for a failed document from the failed stage.
     *
     * @param int $documentId
     * @return void
     */
    public function retryProcessing(int $documentId): void;
}
