import { CommandHandler, EventPublisher, ICommandHandler } from "@nestjs/cqrs";
import { RegisterUserCommand } from "./register-user.command";
import { User } from "../../model/user/user.entity";

@CommandHandler(RegisterUserCommand)
export class RegisterUserHandler implements ICommandHandler<RegisterUserCommand> {
    constructor(private readonly publisher: EventPublisher) { }

    async execute(command: RegisterUserCommand): Promise<{ id: string }> {
        const { id, fullName } = command;

        const nameParts = fullName.trim().split(/\s+/);
        const firstName = nameParts[0] || '';
        const lastName = nameParts.slice(1).join(' ') || '';

        const user = this.publisher.mergeObjectContext(new User(id));
        user.updateFullname(firstName, lastName);
        user.commit();

        console.log(id);

        return { id };
    }
}
