import { Command } from "@nestjs/cqrs";

export class RegisterUserCommand extends Command<{ id: string }> {
    constructor(
        public readonly id: string, //TODO: make VO
        public readonly fullName: string
    ) {
        super();
    }
}