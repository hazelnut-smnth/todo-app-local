'use strict';
document.querySelectorAll('.cancel_btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const taskId = btn.dataset.taskId; //等价于const taskId = btn.getAttribute('data-task-id')
    cancelEdit(taskId);
  });
});
document.querySelectorAll('.edit_link').forEach(link => {
  link.addEventListener('click', e => {
    e.preventDefault();
    const taskId = link.dataset.taskId;
    startEdit(taskId);
  });
});
document.querySelectorAll('.clear_date_btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const taskId = btn.dataset.taskId;
    clearDate(taskId);
  });
});
function startEdit(taskId) {
  document.querySelector(`#display-${taskId}`).style.display = 'none';
  document.querySelector(`#edit-form-${taskId}`).style.display = 'flex';
  document.querySelector(`#edit-button-${taskId}`).style.display = 'none';
  document.querySelector(`#edit-form-${taskId} input[type="text"]`).focus();
}
function cancelEdit(taskId) {
  const form = document.querySelector(`#edit-form-${taskId}`);
  form.reset();
  document.querySelector(`#display-${taskId}`).style.display = 'flex';
  document.querySelector(`#edit-form-${taskId}`).style.display = 'none';
  document.querySelector(`#edit-button-${taskId}`).style.display = 'block';
}
function clearDate(taskId) {
  document.querySelector(`#due-date-${taskId}`).value = '';
}
