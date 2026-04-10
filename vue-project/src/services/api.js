const API = 'http://ruleengine.test:83';


export async function getRules(groupId) {
    const res = await fetch(`${API}/?action=view&group_id=${groupId}`);
    return res.json();
}

export async function getMainRules(groupId) {
    const res = await fetch(`${API}/?action=rules`);
    return res.json();
}
export async function assignRule(data) {
    const res = await fetch(`${API}/?action=assign`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    return res.json();
}

export const updateRule = async (data) => {
    const res = await fetch(`${API}/?action=update`, {
        method: 'POST',
        body: JSON.stringify(data)
    });
    if (res.status === 'success') {
        emit('refresh');
        emit('close'); //close modal
    }
    return res.json();
};

export const deleteRule = async (id) => {
    const res = await fetch(`${API}/?action=delete`, {
        method: 'POST',
        body: JSON.stringify({ id })
    });
    return res.json();
};


