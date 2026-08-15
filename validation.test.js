test('user can type in project form fields', () => {
  render(<App />);

  const projectInput = screen.getByPlaceholderText(/project name/i);
  const statusInput = screen.getByDisplayValue(/active/i);

  fireEvent.change(projectInput, {
    target: { value: 'PM System' }
  });

  expect(projectInput.value).toBe('PM System');

  expect(statusInput).toBeInTheDocument();
});