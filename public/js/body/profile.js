
    const usersElement = document.getElementById('users')
    const messagesElement = document.getElementById('messages')

    Echo.join('chat')
    .here((users) => {
    users.forEach((user, index) => {
        const element = document.createElement('li')
        element.setAttribute('id', user.id)
        element.setAttribute('onclick', `greetUser("${user.id}")`)
        element.innerText = user.name

        usersElement.appendChild(element)
    })
})
    .joining((user) => {
    const element = document.createElement('li')
    element.setAttribute('id', user.id)
    element.setAttribute('onclick', `greetUser("${user.id}")`)
    element.innerText = user.name

    usersElement.appendChild(element)
})
    .leaving((user) => {
    const element = document.getElementById(user.id)
    element.parentNode.removeChild(element)
})
    .listen('MessageSent', (e) => {
    const element = document.createElement('li')
    element.innerText = e.user.name + ': ' + e.message;

    messagesElement.appendChild(element)
})

