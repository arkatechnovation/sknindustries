-- Before running this on live: take a full live DB backup first.
-- Confirm the selected database name with: SELECT DATABASE();

SELECT id, slug_url, canonical_url FROM blog WHERE id IN (53,65,67);

UPDATE blog
SET slug_url = '/how-to-find-the-best-eucalyptus-pallet-manufacturer',
    canonical_url = 'blog-detail-how-to-find-the-best-eucalyptus-pallet-manufacturer'
WHERE id = 53;

UPDATE blog
SET canonical_url = 'blog-detail-best-wooden-pallets-manufacturers-near-you'
WHERE id = 65;

UPDATE blog
SET canonical_url = 'blog-detail-strong-wooden-pallets-for-safe-and-secure-shipping'
WHERE id = 67;
