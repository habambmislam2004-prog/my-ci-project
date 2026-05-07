function isInputValid(value) {
    return value.trim() !== "";
}

test('يجب أن يفشل إذا كانت المهمة فارغة', () => {
    expect(isInputValid("")).toBe(false);
});

test('يجب أن ينجح إذا كانت المهمة تحتوي نصاً', () => {
    expect(isInputValid("تعلم CI")).toBe(true);
});