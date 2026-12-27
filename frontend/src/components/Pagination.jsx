export default function Pagination({ meta, onPageChange }) {
  if (!meta || meta.last_page <= 1) return null;

  const buttonClass =
    'px-3 py-1.5 rounded border dark:border-gray-700 disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors';

  return (
    <nav aria-label="Pagination" className="flex items-center justify-between text-sm text-gray-600 dark:text-gray-300">
      <span>
        Page {meta.current_page} of {meta.last_page} ({meta.total} tickets)
      </span>
      <div className="flex gap-2">
        <button
          type="button"
          className={buttonClass}
          disabled={meta.current_page <= 1}
          onClick={() => onPageChange(meta.current_page - 1)}
        >
          Previous
        </button>
        <button
          type="button"
          className={buttonClass}
          disabled={meta.current_page >= meta.last_page}
          onClick={() => onPageChange(meta.current_page + 1)}
        >
          Next
        </button>
      </div>
    </nav>
  );
}
