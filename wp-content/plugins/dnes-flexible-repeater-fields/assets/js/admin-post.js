jQuery(document).ready(function ($) {

	/* ── Initialise sortable on all existing repeaters ───────── */
	$('.acf-repeater').each(function () {
		initSortable($(this));
	});

	function initSortable($repeater) {
		$repeater.find('table.acf-table > tbody').sortable({
			handle: '.acf-row-handle.order',
			items: '> tr:not(.acf-empty-row)',
			placeholder: 'ui-sortable-placeholder',
			forceHelperSize: true,
			forcePlaceholderSize: true,
			start: function (e, ui) {
				ui.placeholder.height(ui.item.height());
			},
			stop: function () {
				renumberRows($repeater);
			}
		});
	}

	/* ── Add Row ─────────────────────────────────────────────── */
	$(document).on('click', '.acf-repeater [data-event="add-row"]', function (e) {
		e.preventDefault();

		var $repeater = $(this).closest('.acf-repeater');
		var $tbody    = $repeater.find('table.acf-table > tbody');
		var $template = $repeater.find('.acf-repeater-template tr');

		// Remove empty notice
		$tbody.find('.acf-empty-row').remove();

		// Generate unique row id
		var rowId = 'row_' + Date.now() + '_' + Math.floor(Math.random() * 9999);

		// Clone template row
		var $newRow = $template.clone();

		// Replace placeholder in name/id attributes
		$newRow.find('[name]').each(function () {
			$(this).attr('name', $(this).attr('name').replace(/acfcloneindex/g, rowId));
		});
		$newRow.find('[id]').each(function () {
			$(this).attr('id', $(this).attr('id').replace(/acfcloneindex/g, rowId));
		});

		$newRow.attr('data-id', rowId);
		$tbody.append($newRow);
		renumberRows($repeater);
	});

	/* ── Remove Row ──────────────────────────────────────────── */
	$(document).on('click', '.acf-repeater [data-event="remove-row"]', function (e) {
		e.preventDefault();

		var $row      = $(this).closest('tr');
		var $repeater = $row.closest('.acf-repeater');
		var $tbody    = $repeater.find('table.acf-table > tbody');

		$row.remove();
		renumberRows($repeater);

		// Show empty notice if no rows left
		if ($tbody.children('tr').length === 0) {
			var cols = $repeater.find('table.acf-table > thead > tr > th').length;
			$tbody.append(
				'<tr class="acf-empty-row"><td colspan="' + cols + '">No rows found. Click &ldquo;Add Row&rdquo; to add one.</td></tr>'
			);
		}
	});

	/* ── Renumber visible row handles ────────────────────────── */
	function renumberRows($repeater) {
		$repeater.find('table.acf-table > tbody > tr:not(.acf-empty-row)').each(function (i) {
			$(this).find('.acf-row-handle.order span').text(i + 1);
		});
	}
});
